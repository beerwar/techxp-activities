Week 10 Lesson 1 - Task 3:

If password_hash had been VARCHAR(60): A bcrypt hash from password_hash() is exactly 60 characters today, so it would fit and the login would work at first. But PASSWORD_DEFAULT is designed to change as better algorithms come along, and those hashes can be longer than 60 characters. A VARCHAR(60) column would cut a longer hash off, with at most a warning and no error in the code. Every password_verify() would then fail, because it would be comparing against a damaged hash, so nobody could log in. Nothing in the PHP would point at the column as the cause. VARCHAR(255) leaves room for hashes to grow.


Week 10 Lesson 2 - Task 1:

The first ' closed the string that my code opened, so everything after it stopped being data and became SQL. OR '1'='1' is always true, so the WHERE matched every row and the first user came back. The -- started a comment, which disabled the leftover closing quote.

Week 10 Lesson 2 - Task 2: 

The structure of the query was fixed before my input arrived, so MySQL didn't read the payload as SQL. It just searched for a user whose email is literally ' OR 1=1 #, found nobody, and fetch() returned false.

Week 10 Lesson 2 Task 3:

ERROR 1142 (42000): DROP command denied to user 'wst_app'@'localhost' for table `wst_week9`.`drop_test`