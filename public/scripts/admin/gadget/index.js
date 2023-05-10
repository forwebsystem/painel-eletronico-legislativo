$(function () {

    var html = $('gadgets');

    objAjax.sendJson(base_url.concat('/admin/gadgets'), {}, function (result) {

        processarLinhas(result.dados);

    });

    function processarLinhas(linhas) {

        for (var linha in linhas) {

            html.append('<div class="row" data-linha="' + linha + '"></div>');

            var gadgests = linhas[linha];

            for (var i in gadgests) {

                carregarGadget(linha, gadgests[i]);

            }

        }
    }

    function carregarGadget(linha, gadget) {

        var linhaGadget = html.find('[data-linha=' + linha + ']');

        var 
        url = base_url.concat('/admin/gadgets/html/' + gadget['nome']),
        div = $('<gadget>', {
            'class': 'col-xs-12 col-md-' + gadget['columas'],
            'data-nome': gadget['nome'],
            'data-action' : url
        }).append(
            '<div class="box box-info">' +
            '   <div class="box-header with-border">' +
            '       <h3 class="box-title">' + gadget['titulo'] + '</h3>' +
            '   </div>' +
            '   <div class="box-body">' +
            '       <i class="fa fa-refresh fa-spin"></i> Carregando aguarde ' +
            '   </div>' +
            '</div>'
        );

        linhaGadget.append(div);

        
        var carregarConteudoGadget = function () {

            objAjax.sendJson(url, {}, function (result) {

                var html = linhaGadget
                    .find('[data-nome=' + gadget['nome'] + ']')
                    .find('.box-body')
                    .html(result.html); 

                linhaGadget.find('[data-nome=' + gadget['nome'] + ']').css('display', result['display']);

                if (result['recarregar_em'] > 0) {
                    setTimeout(carregarConteudoGadget, 1000 * result['recarregar_em']);
                }

            }, null, null, 'GET', function() {
                setTimeout(carregarConteudoGadget, 5000);
            })

        };

        carregarConteudoGadget();

    }

    carregarConteudoGadget = function(gadget) {

        var 
            linhaGadget = gadget.parents('gadgets'),
            gadgetUrl = gadget.data('action'),
            gadgetNome = gadget.data('nome');

        objAjax.sendJson(gadgetUrl, {}, function (result) {

            var html = linhaGadget
                .find('[data-nome=' + gadgetNome + ']')
                .find('.box-body')
                .html(result.html); 

            if (result['recarregar_em'] > 0) {
                setTimeout(carregarConteudoGadget, 1000 * result['recarregar_em']);
            }

        }, null, null, 'GET', function() {
            setTimeout(carregarConteudoGadget, 5000);
        })

    };

});