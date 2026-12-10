USE vulnshop;

INSERT INTO users (username, password, email, role, api_token, bio, balance) VALUES
('admin', MD5('admin123'),   'admin@vulnshop.local', 'admin', 'tok_ADM_7f3a91c2e5', 'Dueño de la tienda.', 9999.00),
('alice', MD5('alice123'),   'alice@example.com',    'user',  'tok_ALC_1122aabb',   'Amante del café.',    150.50),
('bob',   MD5('bob123'),     'bob@example.com',      'user',  'tok_BOB_99cc88dd',   'Compro cosas raras.', 20.00),
('sheila',MD5('Password123'),'sheila@example.com',   'user',  'tok_SHL_4455eeff',   'Solo mirando.',       0.00);

INSERT INTO products (name, description, price, stock, image_color) VALUES
('Café de especialidad', 'Grano 250g, origen Huila.',            32.00, 25, '#7c3aed'),
('Teclado mecánico',     'Switches azules, layout ES.',          89.90, 10, '#0ea5e9'),
('Mouse inalámbrico',    '2.4GHz, 1600 DPI.',                    24.50, 40, '#22c55e'),
('Monitor 27"',          'IPS 1440p 75Hz.',                     229.00,  5, '#f59e0b'),
('Taza "root"',          'Cerámica 300ml.',                       9.99, 100, '#ef4444'),
('Cable USB-C',          '1.5m, 100W.',                          12.00, 60, '#64748b');

INSERT INTO comments (product_id, user_id, author, body) VALUES
(1, 2, 'alice', 'El mejor café que he probado.'),
(2, 3, 'bob',   'Hace mucho ruido pero me gusta.');

INSERT INTO login_log (username, ip, ok) VALUES ('admin', '127.0.0.1', 1);
