const voidElements = new Set([
    'area',
    'base',
    'br',
    'col',
    'embed',
    'hr',
    'img',
    'input',
    'link',
    'meta',
    'param',
    'source',
    'track',
    'wbr',
]);

function lineAt(source, index) {
    return source.slice(0, index).split(/\r\n|\r|\n/).length;
}

function findTagEnd(source, start) {
    let quote = '';

    for (let index = start; index < source.length; index += 1) {
        const character = source[index];

        if (quote) {
            if (character === quote) quote = '';
        } else if (character === '"' || character === "'") {
            quote = character;
        } else if (character === '>') {
            return index;
        }
    }

    return -1;
}

function error(message, source, index) {
    return { message, line: lineAt(source, index) };
}

export function validateHtmlStructure(source) {
    const stack = [];
    let cursor = 0;

    while (cursor < source.length) {
        if (source.startsWith('<!--', cursor)) {
            const commentEnd = source.indexOf('-->', cursor + 4);
            if (commentEnd === -1) {
                return error('Komentar HTML belum ditutup dengan -->.', source, cursor);
            }
            cursor = commentEnd + 3;
            continue;
        }

        if (source[cursor] !== '<') {
            cursor += 1;
            continue;
        }

        if (source[cursor + 1] === '!' || source[cursor + 1] === '?') {
            const declarationEnd = findTagEnd(source, cursor + 2);
            if (declarationEnd === -1) {
                return error('Deklarasi HTML belum ditutup dengan >.', source, cursor);
            }
            cursor = declarationEnd + 1;
            continue;
        }

        const closing = source[cursor + 1] === '/';
        const nameStart = cursor + (closing ? 2 : 1);
        const nameMatch = /^[A-Za-z][A-Za-z0-9:-]*/.exec(source.slice(nameStart));

        if (!nameMatch) {
            if (closing) {
                return error('Tag penutup HTML tidak lengkap.', source, cursor);
            }
            cursor += 1;
            continue;
        }

        const name = nameMatch[0].toLowerCase();
        const tagEnd = findTagEnd(source, nameStart + nameMatch[0].length);
        if (tagEnd === -1) {
            return error(`Tag ${closing ? 'penutup' : 'pembuka'} <${name}> belum lengkap; tambahkan >.`, source, cursor);
        }

        const trailingContent = source.slice(nameStart + nameMatch[0].length, tagEnd).trim();
        if (closing) {
            if (trailingContent) {
                return error(`Tag penutup </${name}> memiliki isi yang tidak valid.`, source, cursor);
            }
            if (voidElements.has(name)) {
                return error(`Elemen <${name}> tidak memiliki tag penutup.`, source, cursor);
            }

            const current = stack.at(-1);
            if (current?.name !== name) {
                const openElement = stack.findLast((element) => element.name === name);
                if (openElement) {
                    return error(`Tag <${current.name}> harus ditutup sebelum </${name}>.`, source, cursor);
                }
                return error(`Tag penutup </${name}> tidak memiliki tag pembuka yang cocok.`, source, cursor);
            }

            stack.pop();
            cursor = tagEnd + 1;
            continue;
        }

        const selfClosing = /\/\s*$/.test(trailingContent);
        if (voidElements.has(name)) {
            cursor = tagEnd + 1;
            continue;
        }
        if (selfClosing) {
            return error(`Tag <${name}/> tidak dapat menutup dirinya sendiri di HTML; gunakan </${name}>.`, source, cursor);
        }

        stack.push({ name, index: cursor });
        cursor = tagEnd + 1;

        if (name === 'script' || name === 'style') {
            const closeTag = new RegExp(`<\\/\\s*${name}\\s*>`, 'ig');
            closeTag.lastIndex = cursor;
            const match = closeTag.exec(source);
            if (!match) {
                return error(`Tag <${name}> belum ditutup.`, source, stack.at(-1).index);
            }
            cursor = match.index;
        }
    }

    const unclosed = stack.at(-1);
    if (unclosed) {
        return error(`Tag <${unclosed.name}> belum ditutup.`, source, unclosed.index);
    }

    return null;
}
