-- Query A: Usuarios com mais produtos (top 10)
SELECT
    u.id,
    u.nome,
    u.email,
    COALESCE(COUNT(p.id), 0) AS total_produtos
FROM users u
LEFT JOIN produtos p ON p.user_id = u.id
GROUP BY u.id, u.nome, u.email
ORDER BY total_produtos DESC
LIMIT 10;

-- Query B: Produto mais caro por usuario (window function)
SELECT
    u.nome AS usuario,
    u.email,
    p.nome AS produto,
    p.preco
FROM (
    SELECT
        *,
        ROW_NUMBER() OVER (PARTITION BY user_id ORDER BY preco DESC) AS rn
    FROM produtos
) p
INNER JOIN users u ON u.id = p.user_id
WHERE p.rn = 1
ORDER BY p.preco DESC;

-- Query C: Quantidade de produtos por faixa de preco
SELECT
    CASE
        WHEN preco BETWEEN 0 AND 50 THEN '1 - R$ 0 a R$ 50'
        WHEN preco BETWEEN 50.01 AND 200 THEN '2 - R$ 50,01 a R$ 200'
        WHEN preco BETWEEN 200.01 AND 1000 THEN '3 - R$ 200,01 a R$ 1.000'
        WHEN preco > 1000 THEN '4 - Acima de R$ 1.000'
    END AS faixa_preco,
    COUNT(*) AS quantidade,
    SUM(preco) AS valor_total
FROM produtos
GROUP BY faixa_preco
ORDER BY faixa_preco;
