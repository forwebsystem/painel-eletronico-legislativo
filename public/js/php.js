this.__defineGetter__("__FILE__", function () {
    var stack = ((new Error).stack).split("\n");

    if (stack[0] == "Error") { // Chromium
        var m;
        if (m = stack[2].match(/\((.*):[0-9]+:[0-9]+\)/))
            return m[1];
    } else { // Firefox, Opera
        return stack[1].split("@")[1].split(":").slice(0, -1).join(":");
    }
});
this.__defineGetter__("__GET__", function () {
    var stack = ((new Error).stack).split("\n");

    if (stack[0] == "Error") { // Chromium
        var m;
        if (m = stack[2].match(/\((.*):[0-9]+:[0-9]+\)/))
            return getParamentrosUrl(m[1]);
        else
            return '';
    } else { // Firefox, Opera
        return getParamentrosUrl(stack[1].split("@")[1].split(":").slice(0, -1).join(":"));
    }
});

function include(file_path, callback) {

    var j = document.createElement("script");
    /*
     * criando um elemento script:
     * </script><script></script>
     */
    j.type = "text/javascript";
    /*
     * informando o type como text/javacript:
     * <script type="text/javascript"></script>
     */
    j.src = file_path;
    j.onload = callback;
    /*
     * Inserindo um src com o valor do parámetro file_path:
     * <script type="javascript" src="+file_path+"></script>
     */


    document.body.appendChild(j);
    /*
     * Inserindo o seu elemento(no caso o j)
     * como filho(child) do BODY: <html><body><script
     * type="javascript" src="+file_path+"></script></body></html>
     */

}

function include_once(file_path, callback, pos) {

    var sc = document.getElementsByTagName("script");

    //Sempre cria uma lista
    if ('string' == typeof file_path) {
        file_path = [file_path];
    }
    //Caso não tenha iniciado, coloca a possição na primeira casa
    if (empty(pos)) {
        pos = 0;
    }

    //Verifica se a possição contem na lista
    if (pos < file_path.length) {

        var file = file_path[pos];

        //Verifica se o arquivo jÃ¡ foi inserido anteriormente
        for (var x in sc)
            if (null != sc[x] && sc[x].src != null
                && sc[x].src.indexOf(file) != -1)
                return include_once(file_path, callback, ++pos);

        //Inclui o arquivo e pesquisa proxima 
        return include(file, function () {
            include_once(file_path, callback, ++pos);
        });

    }

    return (callback) ? callback() : true;
}

function array_keys(input, search_value, argStrict) {
    //  discuss at: http://phpjs.org/functions/array_keys/
    // original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    //    input by: Brett Zamir (http://brett-zamir.me)
    //    input by: P
    // bugfixed by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // bugfixed by: Brett Zamir (http://brett-zamir.me)
    // improved by: jd
    // improved by: Brett Zamir (http://brett-zamir.me)
    //   example 1: array_keys( {firstname: 'Kevin', surname: 'van Zonneveld'} );
    //   returns 1: {0: 'firstname', 1: 'surname'}

    var search = typeof search_value !== 'undefined',
        tmp_arr = [],
        strict = !!argStrict,
        include = true,
        key = '';

    if (input && typeof input === 'object' && input.change_key_case) { // Duck-type check for our own array()-created PHPJS_Array
        return input.keys(search_value, argStrict);
    }

    for (key in input) {
        if (input.hasOwnProperty(key)) {
            include = true;
            if (search) {
                if (strict && input[key] !== search_value) {
                    include = false;
                } else if (input[key] != search_value) {
                    include = false;
                }
            }

            if (include) {
                tmp_arr[tmp_arr.length] = key;
            }
        }
    }

    return tmp_arr;
}

function array_values(input) {
    //  discuss at: http://phpjs.org/functions/array_values/
    // original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // improved by: Brett Zamir (http://brett-zamir.me)
    //   example 1: array_values( {firstname: 'Kevin', surname: 'van Zonneveld'} );
    //   returns 1: {0: 'Kevin', 1: 'van Zonneveld'}

    var tmp_arr = [],
        key = '';

    if (input && typeof input === 'object' && input.change_key_case) { // Duck-type check for our own array()-created PHPJS_Array
        return input.values();
    }

    for (key in input) {
        tmp_arr[tmp_arr.length] = input[key];
    }

    return tmp_arr;
}

/**
 * @see http://rogeriolino.wordpress.com/2007/07/23/javascript-replaceall/
 * @param {type} string
 * @param {type} token
 * @param {type} newtoken
 * @returns {unresolved}
 */
function replaceAll(string, token, newtoken) {
    if (string == undefined) {
        return '';
    }
    while (string.indexOf(token) != -1) {
        string = string.replace(token, newtoken);
    }
    return string;
}

/**
 * Função para verificar se a varriavel e null ou vazia.
 *
 * @author http://phpjs.org/functions/empty:392
 * @param mixed_var
 * @return boolean
 */
function empty(mixed_var) {
    var key;
    if (mixed_var === "" || mixed_var === 0 || mixed_var === "0" || mixed_var === null || mixed_var === false || typeof mixed_var === 'undefined') {
        return true;
    }
    if (typeof mixed_var == 'object') {
        for (key in mixed_var) {
            return false;
        }
        return true;
    }
    return false;
}

/**
 * Busca os parametros do arquivo
 * @param   {string} url
 * @returns {Array} Paramentros localizandos no arquivo
 */
function getParamentrosUrl(url) {
    var parametros = [];
    try {

        var dados = url.split('?');

        if (dados.length <= 1) {
            return [];
        }

        dados = dados[1].split('&');

        for (var d in dados) {
            var valor = dados[d];

            var p = valor.split('=');
            parametros[p[0]] = p[1];
        }
    } catch (e) {
        parametros = [];
    }
    return parametros;
}

/**
 * Localiza um arquivo js e retorna os seus parametros
 * @param   {string} file_path
 * @returns {Array}
 */
function getParamentros(file_path) {
    var sc = document.getElementsByTagName("script");
    for (var x in sc)
        if (null != sc[x] && sc[x].src != null
            && sc[x].src.indexOf(file_path) != -1) {
            return getParamentrosUrl(sc[x].src);
        }
}

/**
 * Trava o sistema por algum segundos
 * @param {int} seconds Tempo que deseja ficar parado em segundos
 * @returns {undefined}
 */
function sleep(seconds) {

    var milliseconds = seconds * 1000;

    var start = new Date().getTime();
    for (var i = 0; i < 1e7; i++) {
        if ((new Date().getTime() - start) > milliseconds) {
            break;
        }
    }
}

function sha1(str) {
    //  discuss at: http://locutusjs.io/php/sha1/
    // original by: Webtoolkit.info (http://www.webtoolkit.info/)
    // improved by: Michael White (http://getsprink.com)
    // improved by: Kevin van Zonneveld (http://kvz.io)
    //    input by: Brett Zamir (http://brett-zamir.me)
    //      note 1: Keep in mind that in accordance with PHP, the whole string is buffered and then
    //      note 1: hashed. If available, we'd recommend using Node's native crypto modules directly
    //      note 1: in a steaming fashion for faster and more efficient hashing
    //   example 1: sha1('Kevin van Zonneveld')
    //   returns 1: '54916d2e62f65b3afa6e192e6a601cdbe5cb5897'

    var hash;
    try {
        var crypto = require('crypto');
        var sha1sum = crypto.createHash('sha1');
        sha1sum.update(str);
        hash = sha1sum.digest('hex');
    } catch (e) {
        hash = undefined;
    }

    if (hash !== undefined) {
        return hash;
    }

    var _rotLeft = function (n, s) {
        var t4 = (n << s) | (n >>> (32 - s));
        return t4;
    };

    var _cvtHex = function (val) {
        var str = '';
        var i;
        var v;

        for (i = 7; i >= 0; i--) {
            v = (val >>> (i * 4)) & 0x0f;
            str += v.toString(16);
        }
        return str;
    };

    var blockstart;
    var i, j;
    var W = new Array(80);
    var H0 = 0x67452301;
    var H1 = 0xEFCDAB89;
    var H2 = 0x98BADCFE;
    var H3 = 0x10325476;
    var H4 = 0xC3D2E1F0;
    var A, B, C, D, E;
    var temp;

    // utf8_encode
    str = unescape(encodeURIComponent(str));
    var strLen = str.length;

    var wordArray = [];
    for (i = 0; i < strLen - 3; i += 4) {
        j = str.charCodeAt(i) << 24 |
            str.charCodeAt(i + 1) << 16 |
            str.charCodeAt(i + 2) << 8 |
            str.charCodeAt(i + 3);
        wordArray.push(j);
    }

    switch (strLen % 4) {
        case 0:
            i = 0x080000000;
            break;
        case 1:
            i = str.charCodeAt(strLen - 1) << 24 | 0x0800000;
            break;
        case 2:
            i = str.charCodeAt(strLen - 2) << 24 | str.charCodeAt(strLen - 1) << 16 | 0x08000;
            break;
        case 3:
            i = str.charCodeAt(strLen - 3) << 24 |
                str.charCodeAt(strLen - 2) << 16 |
                str.charCodeAt(strLen - 1) <<
                8 | 0x80;
            break
    }

    wordArray.push(i);

    while ((wordArray.length % 16) !== 14) {
        wordArray.push(0);
    }

    wordArray.push(strLen >>> 29);
    wordArray.push((strLen << 3) & 0x0ffffffff);

    for (blockstart = 0; blockstart < wordArray.length; blockstart += 16) {
        for (i = 0; i < 16; i++) {
            W[i] = wordArray[blockstart + i];
        }
        for (i = 16; i <= 79; i++) {
            W[i] = _rotLeft(W[i - 3] ^ W[i - 8] ^ W[i - 14] ^ W[i - 16], 1);
        }

        A = H0;
        B = H1;
        C = H2;
        D = H3;
        E = H4;

        for (i = 0; i <= 19; i++) {
            temp = (_rotLeft(A, 5) + ((B & C) | (~B & D)) + E + W[i] + 0x5A827999) & 0x0ffffffff;
            E = D;
            D = C;
            C = _rotLeft(B, 30);
            B = A;
            A = temp;
        }

        for (i = 20; i <= 39; i++) {
            temp = (_rotLeft(A, 5) + (B ^ C ^ D) + E + W[i] + 0x6ED9EBA1) & 0x0ffffffff;
            E = D;
            D = C;
            C = _rotLeft(B, 30);
            B = A;
            A = temp;
        }

        for (i = 40; i <= 59; i++) {
            temp = (_rotLeft(A, 5) + ((B & C) | (B & D) | (C & D)) + E + W[i] + 0x8F1BBCDC) & 0x0ffffffff;
            E = D;
            D = C;
            C = _rotLeft(B, 30);
            B = A;
            A = temp;
        }

        for (i = 60; i <= 79; i++) {
            temp = (_rotLeft(A, 5) + (B ^ C ^ D) + E + W[i] + 0xCA62C1D6) & 0x0ffffffff;
            E = D;
            D = C;
            C = _rotLeft(B, 30);
            B = A;
            A = temp;
        }

        H0 = (H0 + A) & 0x0ffffffff;
        H1 = (H1 + B) & 0x0ffffffff;
        H2 = (H2 + C) & 0x0ffffffff;
        H3 = (H3 + D) & 0x0ffffffff;
        H4 = (H4 + E) & 0x0ffffffff;
    }

    temp = _cvtHex(H0) + _cvtHex(H1) + _cvtHex(H2) + _cvtHex(H3) + _cvtHex(H4);

    return temp.toLowerCase();
}

function numberFormat(valor) {
    return new Intl.NumberFormat('BRL', {style: 'currency', currency: 'BRL'}).format(valor);
}