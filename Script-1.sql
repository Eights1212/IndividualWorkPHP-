CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE genres (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE books (
    id SERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    genre_id INTEGER REFERENCES genres(id),
    publication_year INTEGER,
    description TEXT,
    isbn VARCHAR(20) UNIQUE,
    views_count INTEGER DEFAULT 0,
    created_by INTEGER REFERENCES users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO genres (name) VALUES
('Фантастика'),
('Детектив'),
('Роман'),
('Приключения'),
('Ужасы'),
('Научная литература'),
('История'),
('Фэнтези');


SELECT id, username, email, role FROM users;