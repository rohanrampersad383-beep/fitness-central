CREATE DATABASE IF NOT EXISTS fitness_central;
USE fitness_central;

DROP TABLE IF EXISTS Goals;
DROP TABLE IF EXISTS WeightRecords;
DROP TABLE IF EXISTS Workouts;
DROP TABLE IF EXISTS WorkoutCategories;
DROP TABLE IF EXISTS Users;

CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE WorkoutCategories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    category_description VARCHAR(255) NOT NULL
);

CREATE TABLE Workouts (
    workout_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    workout_name VARCHAR(150) NOT NULL,
    duration INT NOT NULL,
    workout_date DATE NOT NULL,
    CONSTRAINT fk_workouts_user
        FOREIGN KEY (user_id) REFERENCES Users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_workouts_category
        FOREIGN KEY (category_id) REFERENCES WorkoutCategories(category_id)
        ON DELETE RESTRICT
);

CREATE TABLE WeightRecords (
    weight_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    weight_value DECIMAL(5,2) NOT NULL,
    record_date DATE NOT NULL,
    CONSTRAINT fk_weight_user
        FOREIGN KEY (user_id) REFERENCES Users(user_id)
        ON DELETE CASCADE
);

CREATE TABLE Goals (
    goal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    goal_description VARCHAR(255) NOT NULL,
    target_value DECIMAL(8,2) NOT NULL,
    target_date DATE NOT NULL,
    CONSTRAINT fk_goals_user
        FOREIGN KEY (user_id) REFERENCES Users(user_id)
        ON DELETE CASCADE
);

INSERT INTO WorkoutCategories (category_name, category_description) VALUES
('Cardio', 'Exercises that improve heart health and stamina'),
('Strength Training', 'Resistance workouts to build muscle and power'),
('Flexibility', 'Stretching and mobility exercises'),
('HIIT', 'Short, intense interval training workouts'),
('Yoga', 'Mind and body exercises focused on balance and control');
