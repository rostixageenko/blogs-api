ALTER TABLE api_test.post
    ADD COLUMN user_id INT;

CREATE INDEX idx_post_user_id
    ON api_test.post (user_id);