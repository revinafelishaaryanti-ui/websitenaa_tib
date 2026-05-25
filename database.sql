CREATE DATABASE db_webadmin;

USE db_webadmin;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100)
);

INSERT INTO user(username,password)
VALUES ('admin', md5('12345'));

ALTER TABLE mahasiswa 
ADD status VARCHAR(20) DEFAULT 'aktif'