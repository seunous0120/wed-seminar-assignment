SELECT users.id AS users_id, COUNT(DISTINCT tweets.id) AS tweets_id_count, COUNT(DISTINCT replys.id) AS replys_id_count FROM users 
LEFT JOIN tweets ON users.id = tweets.user_id
LEFT JOIN replys ON users.id = replys.user_id
GROUP BY users.id;
