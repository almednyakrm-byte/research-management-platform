CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE researches (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE authors (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE projects (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE researches_authors (
  id INT AUTO_INCREMENT,
  research_id INT NOT NULL,
  author_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (research_id) REFERENCES researches(id),
  FOREIGN KEY (author_id) REFERENCES authors(id)
);

CREATE TABLE researches_projects (
  id INT AUTO_INCREMENT,
  research_id INT NOT NULL,
  project_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (research_id) REFERENCES researches(id),
  FOREIGN KEY (project_id) REFERENCES projects(id)
);

CREATE TABLE users_projects (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  project_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (project_id) REFERENCES projects(id)
);

CREATE TABLE users_researches (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  research_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (research_id) REFERENCES researches(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO researches (title, description) VALUES
('Research 1', 'This is research 1'),
('Research 2', 'This is research 2');

INSERT INTO authors (name, email) VALUES
('Author 1', 'author1@example.com'),
('Author 2', 'author2@example.com');

INSERT INTO projects (title, description) VALUES
('Project 1', 'This is project 1'),
('Project 2', 'This is project 2');

INSERT INTO researches_authors (research_id, author_id) VALUES
(1, 1),
(1, 2),
(2, 1);

INSERT INTO researches_projects (research_id, project_id) VALUES
(1, 1),
(2, 2);

INSERT INTO users_projects (user_id, project_id) VALUES
(1, 1),
(1, 2);

INSERT INTO users_researches (user_id, research_id) VALUES
(1, 1),
(1, 2);