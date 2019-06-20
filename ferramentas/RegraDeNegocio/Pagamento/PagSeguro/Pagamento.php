<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 11/05/18
 * Time: 00:48
 */

namespace Ferramentas\RegraDeNegocio\Pagamento\PagSeguro;

use Ferramentas\Helpers\Formatacao;
use Illuminate\Support\Facades\Auth;
use PagSeguro;


class Pagamento
{

    public function gerarPagmento($idReferencia, $senderHash, array $send, array $itens, array $cardHold = [])
    {

            $usuario = Auth::user()->usuario;

            $pagseguro = PagSeguro::setReference($idReferencia)
                ->setSenderInfo([
                    'senderName' => $usuario->name, //Deve conter nome e sobrenome
                    'senderPhone' => Formatacao::telefone($usuario->telefone), //Código de área enviado junto com o telefone
                    'senderEmail' => $usuario->email,
                    'senderHash' => $senderHash,
                    'senderCPF' => Formatacao::cpf($usuario->cpf) //Ou CPF se for Pessoa Física
                ])
                ->setBillingAddress([
                    'billingAddressStreet' => $usuario->logradouro,
                    'billingAddressNumber' => Formatacao::apenasNumero($usuario->numero),
                    'billingAddressDistrict' => $usuario->bairro,
                    'billingAddressPostalCode' => $usuario->cep,
                    'billingAddressCity' => $usuario->cidade->nome,
                    'billingAddressState' => $usuario->estado_id
                ])
                ->setShippingAddress([
                    'shippingAddressStreet' => $usuario->logradouro,
                    'shippingAddressNumber' => Formatacao::apenasNumero($usuario->numero),
                    'shippingAddressDistrict' => $usuario->bairro,
                    'shippingAddressPostalCode' => $usuario->cep,
                    'shippingAddressCity' => $usuario->cidade->nome,
                    'shippingAddressState' => $usuario->estado_id
                ])
                ->setCreditCardHolder($cardHold)
                ->setItems($itens)
                ->send($send);

            return $pagseguro;

    }
}