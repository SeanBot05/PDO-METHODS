CREATE TABLE attendance (
    attendee_id INT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    gender VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (1, 'Kellyan', 'Leba', 'Female', 'kellyan.leba@example.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (2, 'Axl', 'Rose', 'Male', 'axl.rose@gunsnroses.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (3, 'Janis', 'Joplin', 'Female', 'janis.j@bluesrock.org');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (4, 'Mick', 'Jagger', 'Male', 'mick@stones.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (5, 'Stevie', 'Nicks', 'Female', 'stevie.n@fleetwood.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (6, 'Kurt', 'Cobain', 'Male', 'kurt@nirvana.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (7, 'Debbie', 'Harry', 'Female', 'debbie.h@blondie.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (8, 'Eddie', 'Vedder', 'Male', 'eddie.v@pearljam.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (9, 'Joan', 'Jett', 'Female', 'joan.j@blackhearts.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (10, 'Robert', 'Plant', 'Male', 'robert.p@ledzep.com');
INSERT INTO attendance (attendee_id, first_name, last_name, gender, email) VALUES (11, 'Alanis', 'Morissette', 'Female', 'alanis@pill.com');