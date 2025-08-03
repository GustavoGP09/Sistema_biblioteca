

CREATE TABLE tb_usuarios(
    id_usuario              INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombres                 VARCHAR (255) NOT NULL,
    apellidos               VARCHAR (255) NOT NULL,
    ci                      VARCHAR (255) NOT NULL,
    celular                 VARCHAR (255) NULL,
    cargo                   VARCHAR (255) NOT NULL,
    email                   VARCHAR (255) NOT NULL,
    password                TEXT NOT NULL,

    fyh_creacion            DATETIME        NULL,
    fyh_actualizacion       DATETIME        NULL,
    fyh_eliminacion         DATETIME        NULL,
    estado                  VARCHAR (11)    NOT NULL
);


CREATE TABLE tb_libros(
    id_libro                 INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo                   VARCHAR (35)NOT NULL,
    area                     VARCHAR (30) NOT NULL,
    autor                    VARCHAR (255) NOT NULL,
    editorial                VARCHAR (255) NOT NULL,
    titulo                   VARCHAR (255)  NULL,
    ficha                    VARCHAR (255)  NULL,
    formato                  VARCHAR(15) NOT NULL,
    ejemplares               VARCHAR (5) NOT NULL,
    observaciones            TEXT NULL,

    fyh_creacion            DATETIME      NOT  NULL,
    fyh_actualizacion       DATETIME        NULL,
    fyh_eliminacion         DATETIME        NULL,
    estado                  VARCHAR (1)    NOT NULL
);




CREATE TABLE tb_areas(
    id_area         INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    area                     VARCHAR (30) NOT NULL,
   
    fyh_creacion            DATETIME      NOT  NULL,
    fyh_actualizacion       DATETIME        NULL,
    fyh_eliminacion         DATETIME        NULL,
    estado                  VARCHAR (11)    NOT NULL
);


CREATE TABLE tb_editorial(
    id_editorial         INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    editorial                    VARCHAR (255) NOT NULL,
   
    fyh_creacion            DATETIME      NOT  NULL,
    fyh_actualizacion       DATETIME        NULL,
    fyh_eliminacion         DATETIME        NULL,
    estado                  VARCHAR (11)    NOT NULL
);

CREATE TABLE tb_autores(
    id_autor        INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    autor                    VARCHAR (255) NOT NULL,
   
    fyh_creacion            DATETIME      NOT  NULL,
    fyh_actualizacion       DATETIME        NULL,
    fyh_eliminacion         DATETIME        NULL,
    estado                  VARCHAR (11)    NOT NULL
);



CREATE TABLE tb_prestamos (
    id_prestamo INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_libro INT(11) NOT NULL,
    id_usuario INT(11) NOT NULL,
    fecha_prestamo DATETIME NOT NULL,
    fecha_devolucion_estimada DATETIME NOT NULL,
    fecha_devolucion_real DATETIME NULL,
    estado VARCHAR(15) NOT NULL DEFAULT 'Prestado', -- 'Prestado', 'Devuelto', 'Retrasado'
    alerta_enviada TINYINT(1) NOT NULL DEFAULT 0, -- 0 = no, 1 = sí, para no repetir la alerta
    observaciones TEXT NULL,

    fyh_creacion DATETIME NOT NULL,
    fyh_actualizacion DATETIME NULL,
    fyh_eliminacion DATETIME NULL,

    FOREIGN KEY (id_libro) REFERENCES tb_libros(id_libro),
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(id_usuario)
);


   // INSERT INTO tb_usuarios (
    //nombres, apellidos, ci, celular, cargo, email, password, estado
//) VALUES (
  //  'Gustavo', 'Pérez', '12345678', '777888999', 'Administrador', 'admin@biblioteca.com',
    //'$2y$10$6U7ILkpm5skFeOKhR9yqHeZ2VLIl/xdf8rNZTQKC9XqZRcZItuIGa',
   // '1'
//);

/*SET FOREIGN_KEY_CHECKS=0;
DELETE FROM tb_prestamos;
DELETE FROM tb_libros;
SET FOREIGN_KEY_CHECKS=1;
