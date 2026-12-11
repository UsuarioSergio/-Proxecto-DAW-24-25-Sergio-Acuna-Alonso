# Proxecto fin de ciclo
- [Proxecto fin de ciclo](#proxecto-fin-de-ciclo)
  - [Taboleiro do proyecto](#taboleiro-do-proyecto)
  - [Descrición](#descrición)
  - [Instalación / Posta en marcha](#instalación--posta-en-marcha)
  - [Uso](#uso)
  - [Sobre o autor](#sobre-o-autor)
  - [Licenza](#licenza)
  - [Índice](#índice)
  - [Guía de contribución](#guía-de-contribución)
  - [Links](#links)

Por un lado están os clientes que son os proveedores que poden ser tanto diseñadores como fotógrafos por exemplo que estes otorgan uns servicios aos usuarios que son as peroas que se van a casar e contratar estes servicios a traves dá páxina web.

## Taboleiro do proyecto
Está en fase de desenrolo.

## Descrición
O proxecto consiste nunha páxina web onde os usuarios que se van a casar consultan distintas empresas para encargar unha voda. As empresas terán un historial de vodas realizadas con anterioridade e con fotos e videos desas mesmas.

Este proxecto consiste en realizar unha paxina web para que os clientes miren distintas empresas e decidan quen quere que realize a súa voda. Esto abre unha oportunidade de negocio na cal as empresas que queran vender a súa función como organizadores poden pagar unha cuota mensual ou anual para acceder a beneficios como poden ser número maior de fotos e videos que poden publicar no seu perfil e ter máis visibilidade.

As tecnoloxías que empregaranse serán:

1. Frontend: Aquí tanto HTML, CSS e JavaScrpit para mostar todo de unha forma tanto dinámica como adaptada a cada pantalla(móbiles, tablet e ordenadores) e intuitivo para as persoas.
2. Backend: Aquí sería PHP para rexistrar os usuarios e realizar a compra do servicio de vodas.
3. Base de datos: Para finalizar a base de datos é de Mysql para gardar os datos das empresas e usuarios que empregan esta aplicación.

> *EXPLICACIÓN*: Realiza unha breve descrición do proxecto. Non menos de 100 palabras e non máis de 300. Resalta o fundamental *coas túas propias palabras**. Utiliza unha linguaxe correcta, *pero natural**, que o entenda todo o mundo, mesmo e en especial, as persoas que non teñan un coñecemento técnico avanzado. Pode ser un estracto ou resumo de apartados que xa contemples noutros ficheiros.
> Descrición básica das ferramentas/tecnoloxías/linguaxes de programación,... empregados.

## Instalación / Posta en marcha

O metodo empregado será con Docker para despregar de forma fácil tanto PHP como a base de datos, e para acceder será a través do navegador web.


Para acceder ao proxecto explicarei a forma de facelo a través dunha maquina virtual de debian.

Primeiro instalaremos php e docker:
sudo apt update
sudo apt install -y git php php-mysql php-curl php-mbstring docker.io docker-compose
sudo systemctl enable --now docker
sudo usermod -aG docker $USER
newgrp docker


Despois clonamos este proxecto con:
git clone https://github.com/UsuarioSergio/-Proxecto-DAW-24-25-Sergio-Acuna-Alonso.git

Nos movemos a carperta de doc/codificación/php/arosa-vodas:
cd -Proxecto-DAW-24-25-Sergio-Acuna-Alonso/doc/codificación/php/arosa-vodas

Logo levantamos o docker para ver a páxina e darnos permisos ao cartafol de subidas:
mkdir -p uploads
sudo chown -R www-data:www-data uploads
docker-compose up -d

Aquí executaremos o database.sql
docker exec -i arosa_vodas_db mysql -u root -proot_password < database.sql

Para rematar iremos ao navegador da maquina virtual e pondremos o seguinte:
http://localhost:8080

## Uso

O seu uso é buscar en función do que necesites: un decorador, fotografo... Poderás filtrar estes parámetros igual que ordenar dependendo da calificación que teñan. Unha vez decidad que queres controtar podes pagar para comprar o servicio. E en caso de que seas unha empresa que quere promocionarse ten que estar suscrita con calquer plan e publicar na súa perfil os traballos realizados con fotos e videos.


## Sobre o autor

Se trata de Sergio Acuña Alonso, as tecnoloxias que domina son: Javascript, HTML5, PHP e para as bases de datos tanto MySQl como MariaDB. A motivación do proxecto é por ser un mercado con moitos autonomos que querán buscar formas de que os localicen novos clientes para realizar vodas, sendo este un mercado con un potencial con máis posibilidades das que temos agora mesmo e con máis de 160 mil persoas que se casan todos os anos.

Contacto: <sergioacunaalonso2005@gmail.com>


## Licenza


## Índice

1. [Anteproyecto](./doc/1_Anteproxecto.md)
2. [Análise](./doc/2_Analise.md)
3. [Deseño](./doc/3_Deseño.md)
4. [Codificación e probas](./doc/4_Codificacion_e_probas.md)
5. [Implantación](./doc/Implantación.md)
6. [Referencias](./doc/Referencias.md)
7. [Incidencias](./doc//Incidencias.md)

## Guía de contribución



## Links

