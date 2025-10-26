create database leafbanco DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
use leafbanco;
create table usuario (
    id integer auto_increment primary key,
	nome varchar(100) not null,
    usuario varchar(50) not null unique,
    email varchar(100) not null unique,
    senha varchar(255) not null
) ENGINE=InnoDB;

select * from usuario;