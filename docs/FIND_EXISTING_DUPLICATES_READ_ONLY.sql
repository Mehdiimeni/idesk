-- READ ONLY: identify exact duplicates inside a company (includes inactive accounts)
-- Company is taken from portal profiles OR legacy units.
WITH Members AS (
    SELECT DISTINCT COALESCE(p.company_id, un.company_id) AS company_id, u.id, u.name, u.email, u.mobile
    FROM users u
    LEFT JOIN units un ON un.id = u.unit_id
    LEFT JOIN iweb_customer_portal_user_profiles p ON p.user_id = u.id
    WHERE p.company_id IS NOT NULL OR un.company_id IS NOT NULL
)
SELECT company_id, 'NAME' AS duplicate_type, LOWER(TRIM(name)) AS duplicate_value,
       COUNT(*) AS duplicate_count, GROUP_CONCAT(id ORDER BY id) AS user_ids
FROM Members WHERE name IS NOT NULL AND TRIM(name) <> ''
GROUP BY company_id, LOWER(TRIM(name)) HAVING COUNT(*) > 1
UNION ALL
SELECT company_id, 'EMAIL', LOWER(TRIM(email)), COUNT(*), GROUP_CONCAT(id ORDER BY id)
FROM Members WHERE email IS NOT NULL AND TRIM(email) <> ''
GROUP BY company_id, LOWER(TRIM(email)) HAVING COUNT(*) > 1
UNION ALL
SELECT company_id, 'MOBILE', REPLACE(REPLACE(REPLACE(TRIM(mobile), ' ', ''), '-', ''), '+98', '0'),
       COUNT(*), GROUP_CONCAT(id ORDER BY id)
FROM Members WHERE mobile IS NOT NULL AND TRIM(mobile) <> ''
GROUP BY company_id, REPLACE(REPLACE(REPLACE(TRIM(mobile), ' ', ''), '-', ''), '+98', '0') HAVING COUNT(*) > 1;
