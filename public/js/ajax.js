/* global alertify */

// Seguraça em Tokem

var getXsrfToken = function () {
    var cookies = document.cookie.split(';');
    var token = '';

    for (var i = 0; i < cookies.length; i++) {
        var cookie = cookies[i].split('=');
        if (cookie[0] == 'XSRF-TOKEN') {
            token = decodeURIComponent(cookie[1]);
        }
    }

    return token;
};

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

var Ajax = function () {

    var self = this;

    this.sendFiles = function (url, dados, sucesso, fail, type) {

        if (type === undefined) {
            type = 'POST';
        }

        $.ajax({
            url: url,
            dataType: 'JSON',
            type: type,
            data: dados,
            cache: false,
            enctype: 'multipart/form-data',
            contentType: false,
            processData: false,
            beforeSend: function () {
                loading(true);
            },
            complete: function () {
                loading(false);
            },
            success: function (result) {
                if (!result.valid) {

                    var msg = result.error || result.message || 'Erro desconhecido';
                    alertify.error(msg);

                    if (fail) {
                        fail(result);
                    }

                } else if (sucesso) {
                    sucesso(result);
                }

            },
            error: function (error) {
                loading(false);
                alertify.error('Erro não localizado')
            }
        });
    };

    /**
     * Realiza uma busca via ajax, antes verificando se o usuário deseja realizar a consulta
     * @param {string}      url             Url que deseja acessar
     * @param {object}      dados           Dados que serão enviados para o servidor
     * @param {function}    sucesso         Função ao fim do processamento
     * @param {boolean}     carregar_load   Se deseja mostrar que esta carregando
     * @param {string}      mensagem        Mensagem de confirmação
     * @returns {void}
     */
    this.sendJsonConfirm = function (url, dados, sucesso, carregar_load, mensagem) {

        alertify.confirm(mensagem, function (event) {
            if (event) {
                self.sendJson(url, dados, sucesso, null, carregar_load);
            }
        });
    };

    /**
     * Realiza uma busca via ajax
     * @param {string}      url             Url que deseja acessar
     * @param {object}      dados           Dados que serão enviados para o servidor
     * @param {function}    sucesso         Função ao fim do processamento
     * @returns {void}
     */
    this.sendJsonHide = function (url, dados, sucesso, fail) {

        $.ajax({
            url: url,
            dataType: 'JSON',
            type: "POST",
            data: dados,
            success: function (result) {
                try {

                    if (!result.valid) {

                        var msg = result.error || result.message || 'Erro desconhecido';
                        alertify.error(msg);

                        if (fail) {
                            fail(result);
                        }

                    } else if (sucesso) {
                        sucesso(result);
                    }

                } catch (e) {
                    console.log(e);
                }

                return false;
            },
            error: function (error) {
                alertify.error('Erro não encontrado');
            }
        });
    };

    /**
     * Realiza uma busca via ajax
     * @param {string}      url             Url que deseja acessar
     * @param {object}      dados           Dados que serão enviados para o servidor
     * @param {function}    sucesso         Função ao fim do processamento
     * @param {boolean}     carregar_load   Se deseja mostrar que esta carregando
     * @returns {void}
     */
    this.sendJson = function (url, dados, sucesso, fail, carregar_load, type, erro) {

        if (carregar_load === undefined) {
            carregar_load = true;
        }
        if (type === undefined) {
            type = 'GET';
        }

        $.ajax({
            url: url,
            dataType: 'JSON',
            type: type,
            data: dados,
            beforeSend: function () {
                loading(true);
            },
            complete: function () {
                loading(false);
            },
            success: function (result) {
                try {

                    if (!result.valid) {

                        var msg = result.error || result.message || 'Erro desconhecido';
                        // alertify.error(msg);

                        if (fail) {
                            fail(result);
                        }

                    } else if (sucesso) {
                        sucesso(result);
                    }

                } catch (e) {
                    console.log(e);
                }

                return false;
            },
            error: function (result) {
                if (carregar_load)
                    loading(false);

                if (sucesso) {
                    erro(result);
                }
                // alertify.error('Erro não encontrado');
            }
        });
    };

    /**
     * Realiza uma busca via ajax
     * @param {string}      url             Url que deseja acessar
     * @param {object}      dados           Dados que serão enviados para o servidor
     * @param {function}    sucesso         Função ao fim do processamento
     * @returns {void}
     */
    this.sendJsonAsync = function (url, dados, sucesso, fail, type) {

        if (type === undefined) {
            type = 'GET';
        }

        $.ajax({
            type: type,
            url: url,
            data: dados,
            dataType: 'json',
            async: false,
            cache: false,
            timeout: 30000,
            beforeSend: function () {
                loading(true);
            },
            complete: function () {
                loading(false);
            },
            success: function (result) {
                try {

                    if (!result.valid) {

                        var msg = result.error || result.message || 'Erro desconhecido';
                        alertify.error(msg);

                        if (fail) {
                            fail(result);
                        }

                    } else if (sucesso) {
                        sucesso(result);
                    }

                } catch (e) {
                    console.log(e);
                }

                return false;
            },
            error: function (error) {
                    loading(false);

                // alertify.error('Erro não encontrado');
            }
        });
    };

    /**
     * Envia um formulario via ajax
     * @param {Jquery}   form       Formulario que será enviado para
     * @param {function} success    Função que será executado no sucesso do envio
     * @param {function} fail       Função que será executado na falha do envio
     * @returns {Boolean}
     */
    this.sendForm = function (form, success, fail) {

        /*form.find('.errors').remove();

         if (!form.valid()) {
         return false;
         }*/

        self.sendJson(form.attr('action'), form.serialize(), success, fail, false, 'POST');
    };
};

var objAjax = new Ajax();

ValidateAjax = {
    getHTML: function (errArray) {
        var o = '<ul class="errors">';
        $.each(errArray, function (key, value) {
            o += '<li>' + value + '</li>';
        });
        o += '</ul>';
        return o;
    }
};


function loading(visivel) {

    if (visivel) {
        // NProgress.start();
        // $('#loading').modal();
    } else {
        // NProgress.done();
        // $('#loading').modal('hide');
    }
}