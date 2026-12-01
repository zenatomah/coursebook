--  Coursly database

CREATE DATABASE IF NOT EXISTS coursebook CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE coursebook;

DROP TABLE IF EXISTS purchases;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS users;

-- 1) users: 
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL           -- password_hash()
);

-- 2) courses: 
CREATE TABLE courses (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  short_desc  VARCHAR(255) NOT NULL,         
  description TEXT NOT NULL,                 
  learn       TEXT NOT NULL,                 
  category    VARCHAR(50) NOT NULL,
  level       VARCHAR(30) NOT NULL,
  duration    VARCHAR(20) NOT NULL,          
  video       VARCHAR(20) NOT NULL,          
  price       DECIMAL(6,2) NOT NULL,
  image       VARCHAR(100) NOT NULL          
);

-- 3) cart
CREATE TABLE cart (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  user_id   INT NOT NULL,
  course_id INT NOT NULL,
  added_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- 4) purchases
CREATE TABLE purchases (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  course_id    INT NOT NULL,
  price        DECIMAL(6,2) NOT NULL,
  completed    TINYINT DEFAULT 0,            -- 0 = not finished, 1 = completed 
  purchased_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Sample courses 
INSERT INTO courses (title, short_desc, description, learn, category, level, duration, video, price, image) VALUES
('Java Programming', 'Learn Java from scratch',
 'A complete first course in Java. You will install Java, understand how a Java program runs, and learn the basic building blocks of the language step by step. The course ends with a small mortgage calculator project.',
 'Installing Java and how Java code runs|Variables, primitive and reference types|Strings, arrays and type casting|Conditions, loops and a small calculator project',
 'Programming', 'Beginner', '2 h 30 min', 'eIrMbAQSU34', 49.00, 'images/java.png'),

('Python for Beginners', 'Write small, useful scripts in your first week',
 'Python is simple to read and fun to write. This course starts from installing Python and writing your first program, then explains variables, numbers, strings, conditions, loops and functions with short quizzes and exercises.',
 'Installing Python and your first program|Variables, strings and numbers|Conditions, logical operators and loops|Writing functions with arguments',
 'Programming', 'Beginner', '2 h 2 min', 'K5KVEU3aaeQ', 59.00, 'images/python.png'),

('Learn HTML', 'Build your first web page with HTML',
 'Learn how every web page is built. You will choose a code editor, write HTML from zero, add lists, links, images and tables, and build a small leaderboard project. The course ends with forms and the browser Inspect tool.',
 'Headings, paragraphs and lists|Links, images and tables|Div and semantic sections (mini project)|Forms, input types and the Inspect tool',
 'Web', 'Beginner', '2 h 3 min', 'GDGejH3SDNQ', 20.00, 'images/html.png'),

('C++ Programming', 'Learn the basics of C++ in one crash course',
 'A fast and clear introduction to C++. You will create your first console program, then learn data types, conditions, loops, functions and pointers, and finish with the basics of object-oriented programming.',
 'Data types, variables and arrays|if/else, switch and loops|Functions and pointers|Classes, constructors, encapsulation and inheritance',
 'Programming', 'Beginner', '1 h 35 min', '1v_4dL8l8pQ', 60.00, 'images/cpp.png'),

('UI/UX Design Fundamentals', 'Design a full website in Figma',
 'Follow the full design process of a real website. You start with a simple wireframe, turn it into a clean UI layout and finish with a complete mockup in Figma.',
 'What a wireframe is and how to draw one|Building the UI layout|Turning the layout into a mockup|Working step by step in Figma',
 'Design', 'Beginner', '1 h 40 min', 'c9Wg6Cb_YlU', 20.00, 'images/uiux.png'),

('Introduction to AI', 'Understand machine learning and generative AI',
 'A friendly first look at Artificial Intelligence. You will understand what machine learning is, how it is different from normal programming, and how generative AI tools like ChatGPT create text and images.',
 'Machine learning basics|Types of models and how they are trained|Machine learning vs. normal software|Introduction to generative AI',
 'AI', 'Beginner', '2 h', 'tmB5JIX3Lxk', 60.00, 'images/ai.png');