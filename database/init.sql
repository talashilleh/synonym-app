CREATE TABLE words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(50) NOT NULL,
    synonym VARCHAR(50) NOT NULL
);

INSERT INTO words (word, synonym) VALUES
('happy', 'joyful'),
('big', 'large'),
('fast', 'quick'),
('smart', 'clever'),
('small', 'little'),
('begin', 'start'),
('easy', 'simple'),
('cold', 'chilly'),
('hot', 'warm');
