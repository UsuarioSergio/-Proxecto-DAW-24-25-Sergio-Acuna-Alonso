# Requerimientos do sistema

- [Requerimientos do sistema](#requerimientos-do-sistema)
  - [1- Descrición Xeral](#1--descrición-xeral)
  - [2- Funcionalidades](#2--funcionalidades)
  - [3- Tipos de usuarios](#3--tipos-de-usuarios)
  - [4- Contorno operacional](#4--contorno-operacional)
  - [5- Normativa](#5--normativa)
  - [6- Melloras futuras](#6--melloras-futuras)


## 1- Descrición Xeral

O proxecto é unha páxina web onde as persoas que se van casar consultan distintos servizos do sector, desta forma pódese unificar e simplificar a busca do que necesiten nun único sitio web, os usuarios poden consultar os traballos realizados xunto a algúns contidos multimedia no perfil dunha empresa. Esta empresa para poder publicitarse aqui deberá de subscribirse de calquera das formas nesta páxina con distintos tipos de beneficios dependendo do método escollido.


## 2- Funcionalidades

| Acción   |  Proceso        | Entrada| Saída| Actores |
|----------|-----------------|--------|------|---------|
| Busca de empresas para os servizos   | Consultar na Base de Datos filtrando por os datos de entrada |Lugar, palabras clave, tipo de servizo, rango de prezos| Listaxe dos clientes(empresas) cunha tarxeta con un pouco de información| Usuarios (poden ser anónimos)|
| Ver o perfil da empresa   | É cargar este perfil completo con imaxes, vídeos, descrición...  | id empresa(provedor) | Un perfil completo da empresa | Usuarios (poden ser anónimos)|
| Rexistro das empresas   |  Mediante PHP de forma segura gárdanse os datos da empresa na base de datos |  A información da empresa: nome, prezos, contacto...  | Un perfil da empresa no que xestiona o perfil | Empresa|
| Rexistro dos usuarios   |  Mediante PHP de forma segura gárdanse os datos dos usuarios na base de datos |  A información dos usuarios: nome, contrasinal, email, data da voda, teléfono...  | Unha conta do usuario no que xestiona o perfil | Usuarios |
| Subscrición das empresas   | Mediante PHP realizar o pago | o plan elixido e se pagan por un plan de pago tamén datos bancarios, tarxeta... | Unha confirmación do pago e activación do plan tras confirmalo | Empresas |
| Xestión do perfil das empresas   | Con PHP actualizar os datos da empresa na base de datos dunha forma segura | todo o que queira cambiar do perfil completo como as imaxes, descrición, vídeos, prezos... | O perfil da empresa actualizado | Empresas |
| Moderación e xestión da web| Mediante PHP consulta a base de datos para cargar a información da empresa ou actualizala | ID do usuario ou empresa, nome da empresa/usuario para consultar | Listaxe dos datos das empresas que buscan ou actualización da empresa ou usuario | Administrador|

## 3- Tipos de usuarios

- **Usuario anónimo**: Trátase das persoas que acceden á páxina sen iniciar sesión. Os permisos que ten son para buscar distintos servizos buscando se o precisan e non poden facer nada máis.
- **Usuario rexistrado**: Son usuarios que se rexistran ou inician sesión. Estes teñen os mesmos permisos que os anónimos pero ademais poden xestionar o seu perfil e realizar pagos.
- **Empresa**: Estes rexístranse e subscriben á web e poden realizar cambios no seu perfil para atraer a atención dos usuarios. Poden cambiar a descrición e/ou engadir imaxes e vídeos dependendo da subscrición que teñan, ademais de poder xestionar os prezos do servizo que ofrecen.
- **Administrador**: Trátase da persoa que ten acceso total á web, esta persoa pode modificar ou eliminar contas se fixera falta. Pode consultar información dos usuarios e clientes excepto o contrasinal.


## 4- Contorno operacional

Para poder operar coa aplicación web precísase dun navegador web actualizado como son Google Chrome ou Firefox. Será necesario unha conexión a internet que permita amosar todo o contido como imaxes e vídeos das empresas. Unicamente é necesario un dispositivo electrónico que permita navegar pola web.



## 5- Normativa

A normativa que afecta a "Arosavodas" ten que ver con que opera en España e cos datos persoais que se gardan dos usuarios como son: nome, correos electrónicos, teléfonos, datos dos pagos. 
A normativa que nos afecta é a seguinte:

1. **Lei Orgánica 3/2018 de Protección de datos Persoais e Garantía dos dereitos dixitais**

2. **Regulamento Xeral da Protección de Datos**

3. **Lei 34/2002 de Servizos da Sociedade da Información e de Comercio Electrónico**

4. **Real Decreto Lexislativo 1/1996 polo que se aproba o texto refundido dá Lei de Propiedad Intelectual, regulizando, aclarando e armonizando as disposicións legais vixentes sobre a materia**

5. **Lei Orgánica 1/1982 de Protección civil do dereito ao hono, á intimidade persoal e familiar e a propia imaxe**

Para cumprir estas leis a web terá no footer a seguinte información para que os usuarios a poidan ver:

* __Aviso legal__: Para isto se poñerá a información do responsable dos datos persoais da web.
* __Política de privacidade__: Información dos datos persoais que recopilamos e o uso que facemos destes, a forma coa que conseguimos eses datos tamén aparece ademais de a quen cedemos os datos. Ademáis de que persoas que aparezan en imaxes sen consentemento poidan solicitar a retirada destas.
* __Política de cookies__: Aquí explicamos que son as cookies e o uso que facemos delas no sitio web e incluíndo características destas como o son a súa duración.
*  __Termos e Condicións de Uso__: Neste apartado se dice que as empresas ao rexistrarse afirman que poseen os dereitos dás persoas que aparecen nás fotos e videos, e Arosa Vodas non é responsable de isto.


## 6- Melloras futuras

Algunha das melloras sería un sistema para que as empresas e usuarios poidan comunicarse directamente pola web cun chat interno. Otra mellora sería engadir máis idiomas como castelán ou inglés. Para finalizar, un calendario para as empresas e marcar datas nas cales están ocupados ou libres.


[**<-Anterior**](../../README.md)
