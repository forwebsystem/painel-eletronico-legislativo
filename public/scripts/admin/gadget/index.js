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

        var div = $('<gadget>', {
            'class': 'col-xs-12 col-md-' + gadget['columas'],
            'data-nome': gadget['nome']
        }).append(
            '<div class="box box-info">' +
            '   <div class="box-header with-border">' +
            '       <h3 class="box-title">'+gadget['titulo']+'</h3>' +
            '           <div class="box-tools pull-right">' +
            '               <button type="button" class="btn btn-box-tool" data-widget="collapse">' +
            '                   <i class="fa fa-minus"></i>' +
            '               </button>' +
            '          </div>' +
            '   </div>' +
            '   <div class="box-body">' +
            '       <i class="fa fa-refresh fa-spin"></i> Carregando aguarde ' +
            '   </div>' +
            '</div>'
        );

        linhaGadget.append(div);

        objAjax.sendJson(base_url.concat('/admin/gadgets/html/' + gadget['nome']), {}, function (result) {

            var html = linhaGadget
                    .find('[data-nome=' + gadget['nome'] + ']')
                    .find('.box-body')
                    .html(result.html);

        })
    }

});