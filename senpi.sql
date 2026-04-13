CREATE DATABASE senpi;

USE game_tugas;

CREATE TABLE senpi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(400) NOT NULL,
    bullet INT NOT NULL
);

INSERT INTO senpi (nama, bullet) VALUES
('komodo d5', 20),
('T3a1',15),
('m1911', 7),
('m4a1', 35);