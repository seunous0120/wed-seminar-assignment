SELECT tweets.tweet, NULL AS reply, users.first_name,users.last_name 
FROM users
LEFT JOIN tweets ON users.id = tweets.user_id
UNION
SELECT replys.reply, tweets.tweet, users.first_name, users.last_name 
FROM replys
LEFT JOIN users ON users.id = replys.user_id
LEFT JOIN tweets ON tweets.id = replys.tweet_id;