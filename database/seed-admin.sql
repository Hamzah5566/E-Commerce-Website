-- Promotes an existing account to administrator.
-- Register through the site first, then run this with your own email address.

UPDATE users SET Role = 'admin' WHERE Email = 'you@example.com';
