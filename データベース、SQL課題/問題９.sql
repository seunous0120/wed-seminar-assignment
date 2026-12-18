SELECT users.first_name, users.last_name 
FROM users 
LEFT JOIN replys ON users.id = replys.user_id
GROUP BY users.id
HAVING COUNT(replys.id) = (
    SELECT MAX(cnt)
    FROM (
        SELECT COUNT(replys.user_id) AS cnt
        FROM replys
        GROUP BY replys.user_id
        ) AS sub
);