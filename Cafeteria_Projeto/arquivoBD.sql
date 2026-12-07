create database CafeteriaK;
use CafeteriaK;
 
create table cliente(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    email varchar(200) not null,
    telefone varchar(200) not null,
    CPF bigint not null
    senha varchar(200) not null,
    pontos int not null
)engine = InnoDB;
select * from cliente;
 