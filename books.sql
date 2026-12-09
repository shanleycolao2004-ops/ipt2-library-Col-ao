CREATE DATABASE IF NOT EXISTS ipt2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ipt2;
DROP TABLE IF EXISTS books;
CREATE TABLE books (
 isbn VARCHAR(20) PRIMARY KEY, title VARCHAR(150) NOT NULL, author VARCHAR(100) NOT NULL,
 year INT NOT NULL, copies INT NOT NULL, available TINYINT(1) NOT NULL,
 subtitle VARCHAR(150) NULL, genres VARCHAR(150) NOT NULL,
 shelf_floor INT NOT NULL, shelf_section VARCHAR(50) NOT NULL
);
INSERT INTO books (isbn,title,author,year,copies,available,subtitle,genres,shelf_floor,shelf_section) VALUES
('978-971-0000-03','Florante at Laura','Francisco Balagtas',1838,4,1,NULL,'Poetry,Classic',2,'Filipiniana'),
('978-971-0000-04','Noli Me Tangere','Jose Rizal',1887,5,1,'The Social Cancer','Novel,Classic',2,'Filipiniana'),
('978-971-0000-05','El Filibusterismo','Jose Rizal',1891,3,0,'The Reign of Greed','Novel,Classic',2,'Filipiniana'),
('978-971-0000-06','Ibong Adarna','Anonymous',1800,2,0,NULL,'Epic,Classic',1,'Filipiniana'),
('978-971-0000-07','The Little Prince','Antoine de Saint-Exupery',1943,6,1,NULL,'Fantasy,Fiction',3,'Fiction'),
('978-971-0000-08','Introduction to Computing','George Beekman',2012,4,1,'A beginner guide','Technology,Education',1,'IT Books'),
('978-971-0000-09','Harry Potter and the Sorcerers Stone','J. K. Rowling',1997,3,1,NULL,'Fantasy,Fiction',3,'Fiction'),
('978-971-0000-10','Basic Statistics','David S. Moore',2010,2,0,NULL,'Education,Mathematics',1,'Reference');
