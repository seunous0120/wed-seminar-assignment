SELECT replys.tweet_id, COUNT(*) FROM replys GROUP BY replys.tweet_id HAVING COUNT(*) =(
    SELECT MAX(cnt) FROM ( SELECT COUNT(*) AS cnt FROM replys GROUP BY replys.tweet_id) AS sub);