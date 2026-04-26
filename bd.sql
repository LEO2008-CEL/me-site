mysql -u root -h localhost -p
CREATE DATABASE puercos;
create table puercos (
	id int auto_increment primary key, 
	nombre varchar (50),
	costo int ,
	fecha date ,
	inyeccion varchar (50)
	);


	CREATE TABLE medicamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    tipo VARCHAR(50),
    fecha DATE
);

CREATE TABLE alimento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    costo INT,
    tipo VARCHAR(50),
    cantidad VARCHAR(50),
    fecha DATE
);
