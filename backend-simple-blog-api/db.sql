CREATE DATABASE simple_blog;
USE simple_blog;

CREATE table `users`
(`id` INT AUTO_INCREMENT PRIMARY KEY,
 `name` VARCHAR(255), 
 `email` VARCHAR(200) null
);

CREATE table `posts`
(`id` INT AUTO_INCREMENT PRIMARY KEY,
 `title` VARCHAR(50), 
 `content` VARCHAR(200),
 `user_id` INT,
 FOREIGN KEY(`user_id`) REFERENCES users(`id`)
);

CREATE table `comments`
(`id` INT AUTO_INCREMENT PRIMARY KEY,
 `content` VARCHAR(200), 
 `post_id` INT,
 `user_id` INT,
 FOREIGN KEY(`user_id`) REFERENCES users(`id`),
 FOREIGN KEY(`post_id`) REFERENCES posts(`id`)
);
 
 INSERT INTO `users`(`name`,`email`)
 VALUES 
 ("Joe", "joe@hotmail.com"), 
 ("Jad", "jad@gmail.com"), 
 ("John", "john@gmail.com"), 
 ("Jane","jane@yahoo.com"), 
 ("Moe","moe@gmail.com"), ("Alex","alex@hotmail.com");
 
 
 INSERT INTO `posts`(`title`,`content`,`user_id`)
 VALUES
 ("Job","we are hiring web developer",1),
 ("Quiz","what is the best programming language?",2),
 ("fact","Newton discovered gravity",3),
 ("nature","trees help in producing Oxygen during the day",4),
 ("job","we are hiring an accountant",5),
 ("Job","we are hiring java Developer",1),
 ("Job","we are hiring database administrator",1),
 ("fact","in lebanon we have 4 seasons",3),
 ("fact","winter has a cold weather",3),
 ("fact","during summer we go to the beach",3);
 
 INSERT INTO `comments`(`content`,`post_id`,`user_id`)
 VALUES ("I am intersted",1,2), ("I am intersted",5,2), ("I am intersted",6,2),
("I am intersted",7,2), ("I am intersted",1,3), ("salary please",1,4), ("Still available",1,6), 
("Java",2,1), ("PHP",2,1), ("Python",2,3), ("Java",2,4), ("HTML",2,4),
("C#",2,4), ("wooww",3,1), ("breathhhh",4,1);

