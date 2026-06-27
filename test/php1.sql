create database blog2;

use blog2;

create table user (
    id int primary key auto_increment,
    name varchar(100),
    email varchar(100),
    password varchar(255),
    created_at datetime default current_timestamp
);

create table courses1(
id int primary key auto_increment,
coursename varchar(100),
description varchar(100),
duration varchar(100),
image varchar(100),
user_id int,
constraint fk_users foreign key (user_id) references users(id) on delete cascade

)

select * from user;
select * from courses1;
delete from courses1;