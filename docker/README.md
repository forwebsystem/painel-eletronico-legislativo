INSTALAR O DOCKER NO LINUX
================================

* Instlar o docker no link, apenas para referência.

> [docs.docker.com/engine/install/ubuntu/](https://docs.docker.com/engine/install/ubuntu/)


EXECUTANDO O PROJETO
================================

* Criar o arquivo de configuração do docker
~~~
cp $pastaDoProjeto/docker/web/Dockerfile.example $pastaDoProjeto/docker/web/Dockerfile
~~~

* Realize a seguinte correção, dentro do arquivo `$pastaDoProjeto/docker/web/Dockerfile` e altere o usuario `$(whoami)` para o seu usuario do linux
* Dica para descobrir o seu usuario 
~~~
echo $USER
~~~
* Basta executar o comando abaixo.
~~~
sh $pastaDoProjeto/docker/dev-build.sh
~~~
* Se você tiver o Google Chrome ele já será aberto, caso contrario 
só acessar o link [votacaoprojeto.local](http://votacaoprojeto.local)


CRIANDO ATALHO PARA FACILIATAR O ACESSO
================================

* Crie um arquivo dentro do diretorio `/home/$(whoami)/.local/share/applications` com o nome `Conti Service Com.desktop`

~~~
[Desktop Entry]
Name=Gestão de consumidor processa
Exec=$pastaDoProjeto/docker/dev-build.sh
Comment=Votação de projeto
Terminal=false
Icon=gramps
Type=Application
~~~

=============================================
ATALHO PARA ACESSAR A MÁQUINA:

docker exec -itu $ADMIN votacaoprojeto.local /bin/zsh
ou
docker exec -it votacaoprojeto.local /bin/zsh
