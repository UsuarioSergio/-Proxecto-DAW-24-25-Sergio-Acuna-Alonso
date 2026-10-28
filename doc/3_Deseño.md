# FASE DE DESEÑO

- [FASE DE DESEÑO](#fase-de-deseño)
  - [1- Diagrama da arquitectura](#1--diagrama-da-arquitectura)
  - [2- Casos de uso](#2--casos-de-uso)
  - [3- Diagrama de Base de Datos](#3--diagrama-de-base-de-datos)
  - [4- Deseño de interface de usuarios](#4--deseño-de-interface-de-usuarios)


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

![Caso de Uso Arosa Vodas](img/Arosa_Vodas_casos_de_uso.png)

## 3- Diagrama de Base de Datos

![Diagrama Base de Datos](img/base_datos_deseño.png)
![Modelo Entidade Relación](img/Modelo_Entidad_Relacion.png)

## 4- Deseño de interface de usuarios

[Figma do proxecto](./Proxecto(1).fig)

[**<-Anterior**](../../README.md)
