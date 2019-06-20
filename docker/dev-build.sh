#!/bin/bash

#indo para a raiz do projeto
cd $( cd "$(dirname "$0")" ; pwd -P ) && cd ../

#git hooks
cp -rf git-hooks/* ../.git/hooks/
chmod +x ../.git/hooks/
#fim git hooks

VAR_MYSQL_SENHA=toor

CONFIG_ARMAZENAMENTO='mysql'
XDEBUG='off'
PROFILING='on'


while getopts 'c:hd' opt; do
    case $opt in
        c)  CONFIG_ARMAZENAMENTO="$OPTARG" ;;
        p)  PROFILING="$OPTARG" ;;
        d)  XDEBUG="on"    ;;
        h)  echo "-d para ativar o modulo debug com xdebug \n-c para informar o tipo de armazenamento da config. Ex: -c mysql" && exit  ;;
    esac
done


echo "" > docker/web/docker-php-ext-xdebug.ini
if [ "$XDEBUG" = "on" ]; then
echo "=> ATIVANDO MODO DEBUG"
cat <<EOF > docker/web/docker-php-ext-xdebug.ini
zend_extension=/usr/local/lib/php/extensions/no-debug-non-zts-20160303/xdebug.so 
;xdebug.enable=0
xdebug.remote_enable=1
;xdebug.remote_connect_back=0
;xdebug.remote_autostart=0
xdebug.remote_handler=dbgp
xdebug.remote_port=9000
xdebug.remote_host=$(ifconfig | grep Masc:255.255.255.0 | head -n 1 | awk '{print $3}')
xdebug.idekey=docker-xdebug
xdebug.remote_cookie_expire_time= 7200
EOF
fi

if [ "$PROFILING" = "on" ]; then 

cat <<EOF > docker/web/docker-php-ext-tideways_xhprof.ini
extension=/usr/local/include/php/ext/tideways_xhprof/tideways_xhprof.so
EOF

fi

if [ "$CONFIG_ARMAZENAMENTO" = "mysql"  ]; then

echo "=> ATIVANDO ARMAZENAMENTO DA CONFIG PARA O MYSQL"

fi


docker network create dev --subnet=182.100.0.0/16

# ____ ___  _   _ _____ ____  _   _ ___ _   _ ____   ___       ___ __  __    _    ____ _____ _   _ ____        ____   ___   ____ _  _______ ____  
# / ___/ _ \| \ | |_   _|  _ \| | | |_ _| \ | |  _ \ / _ \     |_ _|  \/  |  / \  / ___| ____| \ | / ___|      |  _ \ / _ \ / ___| |/ / ____|  _ \ 
#| |  | | | |  \| | | | | |_) | | | || ||  \| | | | | | | |_____| || |\/| | / _ \| |  _|  _| |  \| \___ \ _____| | | | | | | |   | ' /|  _| | |_) |
#| |__| |_| | |\  | | | |  _ <| |_| || || |\  | |_| | |_| |_____| || |  | |/ ___ \ |_| | |___| |\  |___) |_____| |_| | |_| | |___| . \| |___|  _ < 
# \____\___/|_| \_| |_| |_| \_\\___/|___|_| \_|____/ \___/     |___|_|  |_/_/   \_\____|_____|_| \_|____/      |____/ \___/ \____|_|\_\_____|_| \_\

mkdir -p $(pwd)/docker/web/app
docker build -t forwebsystem/web:71 $(pwd)/docker/web

echo "" > $(pwd)/docker/web/docker-php-ext-xdebug.ini
echo "" > $(pwd)/docker/web/docker-php-ext-tideways_xhprof.ini

# __  ____   ______   ___  _     
#|  \/  \ \ / / ___| / _ \| |    
#| |\/| |\ V /\___ \| | | | |    
#| |  | | | |  ___) | |_| | |___ 
#|_|  |_| |_| |____/ \__\_\_____|
                                

echo "=> CRIANDO MYSQL"

docker rm -f mysql
docker run  -d -p 3306:3306 --net dev -v /var/opt/mysql2/:/var/lib/mysql -v $(pwd)/docker/mysql/my.cnf:/etc/my.cnf -e MYSQL_ROOT_HOST='%' -e MYSQL_ROOT_PASSWORD=$VAR_MYSQL_SENHA --name mysql mysql

#__        _______ ____  
#\ \      / / ____| __ ) 
# \ \ /\ / /|  _| |  _ \ 
#  \ V  V / | |___| |_) |
#   \_/\_/  |_____|____/ 
                     
echo "=> PERMISSÕES DE PASTAS"
mkdir -p logs
sudo chmod -R 777 logs

mkdir -p tmp
sudo chmod -R 777 tmp

echo "=> Criando os alias necessarios"
echo 'alias artisan="docker exec -itu joaopaulo votacaoprojeto.local php artisan "' > ~/.zsh_aliases
echo 'alias composer="docker exec -itu joaopaulo votacaoprojeto.local composer "' >> ~/.zsh_aliases


echo "=> CRIANDO SEVIDOR WEB"
docker rm -f votacaoprojeto.local
docker run -d --net dev -v $(pwd)/:/var/www/html/ --link="mysql" --name votacaoprojeto.local forwebsystem/web:71

echo "=> ATUALIZAR DNS"
DNS=$(docker network inspect --format "{{ range .Containers}}{{print .Name}}@{{ print .IPv4Address}} {{end}}" dev)

for dns in $DNS ;  do
    NOME=$(echo $dns |  cut -d"@" -f1)
    IPV4=$(echo $dns |  cut -d"@" -f2)
    IP=$(echo $IPV4 |  cut -d"/" -f1)
    
    sudo sed -i "/${NOME}$/d" /etc/hosts
    sudo echo -e "$IP    $NOME" | sudo tee -a /etc/hosts

  for dnsNome in $DNS ;  do
     CONTAINERNOME=$(echo "$dnsNome" | cut -d"@" -f1)
     docker exec $CONTAINERNOME bash -c "echo '$IP    $NOME' >> /etc/hosts"
  done 
done


if type google-chrome > /dev/null ; then
    google-chrome http://votacaoprojeto.local 2> /dev/null 1> /dev/null&
fi
