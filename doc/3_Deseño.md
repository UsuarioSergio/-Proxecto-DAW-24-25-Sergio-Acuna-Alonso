# FASE DE DESEÑO

- [FASE DE DESEÑO](#fase-de-deseño)
  - [1- Diagrama da arquitectura](#1--diagrama-da-arquitectura)
  - [2- Casos de uso](#2--casos-de-uso)
  - [3- Diagrama de Base de Datos](#3--diagrama-de-base-de-datos)
  - [4- Deseño de interface de usuarios](#4--deseño-de-interface-de-usuarios)
    - [Páxina inicial](#páxina-inicial)
    - [Páxina cando estás dentro do servizo a comprar](#páxina-cando-estás-dentro-do-servizo-a-comprar)
    - [Páxina do cliente(provedor) para ver o perfil e modificalo](#páxina-do-clienteprovedor-para-ver-o-perfil-e-modificalo)


## 1- Diagrama da arquitectura


```mermaid
graph TD
    subgraph Usuarios["Usuarios / Clientes"]
        UI["UI / Vistas<br/>(Noivos / Provedores)"]:::frontend
        Tecnologias["HTML5, CSS3, JavaScript"]:::frontend
        Tecnologias --- UI
    end

    subgraph Servidor["BACK-END (PHP)"]
        Auth["Autenticación e Sesións"]:::backend
        Catalogo["Xestor Catálogo e Filtros"]:::backend
        Limites_Media["Control de Límites dos arquivos multimedia(número imaxes e videos)"]:::backend
        Stripe["Forma de pago<br/>(Stripe PHP)"]:::backend
        
        Auth --- Catalog
        Catalogo --- Limites_Media
        Limites_Media --- Stripe
    end

    subgraph Infraestrutura["INFRAESTRUTURA EXTERNA"]
        DB[("Base de Datos MariaDB<br/>- Usuarios<br/>- Plans<br/>- Multimedia")]:::database
        StripeAPI{{"API Stripe<br/>(Checkout / Pagos)"}}:::external
    end

    %% Relacións
    Usuarios -- "HTTP / HTTPS<br/>(Peticións GET/POST - Respostas JSON/HTML)" --> Servidor
    Servidor -- "Consultas SQL" --> DB
    Servidor -- "Peticións REST API" --> StripeAPI
```

## 2- Casos de uso

![Caso de Uso Arosa Vodas](img/Arosa_Vodas_casos_uso.png)

## 3- Diagrama de Base de Datos

![Modelo Entidade Relación](img/base_datos_deseño.png)

## 4- Deseño de interface de usuarios

### Páxina inicial

![Modelo Entidade Relación](img/Arosa_Vodas_Pagina_1.png)

### Páxina cando estás dentro do servizo a comprar

![Modelo Entidade Relación](img/Arosa_Vodas_Pagina_2.png)

### Páxina do cliente(provedor) para ver o perfil e modificalo

![Modelo Entidade Relación](img/Arosa_Vodas_Pagina_3.png)

[**<-Anterior**](../../README.md)
