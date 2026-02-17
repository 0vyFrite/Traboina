#!/bin/bash
# Script de migration V2 pour Traboina
# Exécute les modifications SQL pour ajouter les nouvelles tables

echo "🚀 Migration V2 - Ajout des fonctionnalités d'achat"
echo "=================================================="

# Configuration MySQL (à adapter selon votre environnement)
MYSQL_USER="${MYSQL_USER:-root}"
MYSQL_PASS="${MYSQL_PASS:-}"
MYSQL_HOST="${MYSQL_HOST:-localhost}"
MYSQL_DB="${MYSQL_DB:-Traboina}"

# Commande MySQL
if [ -n "$MYSQL_PASS" ]; then
    MYSQL_CMD="mysql -u$MYSQL_USER -p$MYSQL_PASS -h$MYSQL_HOST $MYSQL_DB"
else
    MYSQL_CMD="mysql -u$MYSQL_USER -h$MYSQL_HOST $MYSQL_DB"
fi

echo "📦 Création de la table de configuration..."
$MYSQL_CMD <<EOF
CREATE TABLE IF NOT EXISTS traboina_config (
    config_key VARCHAR(50) PRIMARY KEY,
    config_value VARCHAR(255) NOT NULL,
    description VARCHAR(255) DEFAULT NULL
);

-- Insérer le frais d'achat par défaut (10%)
INSERT INTO traboina_config (config_key, config_value, description) VALUES
('frais_achat_pourcentage', '10', 'Pourcentage de frais d''achat appliqué aux achats via dons financiers')
ON DUPLICATE KEY UPDATE config_value = config_value;
EOF

echo "🛒 Création de la table des achats..."
$MYSQL_CMD <<EOF
CREATE TABLE IF NOT EXISTS traboina_achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    frais_pourcentage DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    montant_total DECIMAL(12,2) NOT NULL,
    date_achat DATETIME NOT NULL,
    is_simulation BOOLEAN NOT NULL DEFAULT FALSE,
    is_validated BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (ville_id) REFERENCES traboina_villes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES traboina_produits(id) ON DELETE CASCADE
);
EOF

echo "📊 Création des vues..."
$MYSQL_CMD <<EOF
-- Vue pour les dons financiers restants
CREATE OR REPLACE VIEW traboina_don_financier_restant AS
SELECT 
    d.id AS don_id,
    d.montant AS montant_initial,
    COALESCE(d.montant, 0) - COALESCE(
        (SELECT SUM(a.montant_total) FROM traboina_achats a WHERE a.is_validated = TRUE),
        0
    ) AS montant_restant,
    d.date_don
FROM traboina_dons d
WHERE d.produit_id IS NULL AND d.montant IS NOT NULL;

-- Vue globale des dons financiers totaux et restants
CREATE OR REPLACE VIEW traboina_solde_financier AS
SELECT 
    COALESCE(SUM(d.montant), 0) AS total_dons_financiers,
    COALESCE(
        (SELECT SUM(a.montant_total) FROM traboina_achats a WHERE a.is_validated = TRUE),
        0
    ) AS total_achats_valides,
    COALESCE(SUM(d.montant), 0) - COALESCE(
        (SELECT SUM(a.montant_total) FROM traboina_achats a WHERE a.is_validated = TRUE),
        0
    ) AS solde_disponible
FROM traboina_dons d
WHERE d.produit_id IS NULL AND d.montant IS NOT NULL;

-- Vue des besoins restants détaillée (incluant les achats)
CREATE OR REPLACE VIEW traboina_besoin_restant_v2 AS
SELECT 
    b.id AS besoin_id,
    b.produit_id,
    b.ville_id,
    b.quantite AS besoin_total,
    v.nom AS ville_nom,
    v.region AS ville_region,
    p.nom AS produit_nom,
    p.type AS produit_type,
    p.prix_unitaire,
    COALESCE(dist_total.deja_distribue, 0) AS deja_distribue,
    COALESCE(achat_total.deja_achete, 0) AS deja_achete,
    (b.quantite - COALESCE(dist_total.deja_distribue, 0) - COALESCE(achat_total.deja_achete, 0)) AS besoin_restant
FROM traboina_besoins b
JOIN traboina_villes v ON b.ville_id = v.id
JOIN traboina_produits p ON b.produit_id = p.id
LEFT JOIN (
    SELECT 
        dist.ville_id,
        don.produit_id,
        SUM(dist.quantite_attribuee) AS deja_distribue
    FROM traboina_distributions dist
    JOIN traboina_dons don ON dist.don_id = don.id
    GROUP BY dist.ville_id, don.produit_id
) dist_total ON dist_total.ville_id = b.ville_id AND dist_total.produit_id = b.produit_id
LEFT JOIN (
    SELECT 
        ville_id,
        produit_id,
        SUM(quantite) AS deja_achete
    FROM traboina_achats
    WHERE is_validated = TRUE
    GROUP BY ville_id, produit_id
) achat_total ON achat_total.ville_id = b.ville_id AND achat_total.produit_id = b.produit_id
HAVING besoin_restant > 0
ORDER BY v.nom ASC, p.nom ASC;
EOF

echo ""
echo "✅ Migration V2 terminée avec succès!"
echo ""
echo "Nouvelles fonctionnalités disponibles:"
echo "  - /achats        : Page d'achats via dons financiers"
echo "  - /recapitulatif : Page de récapitulation avec actualisation AJAX"
echo ""
echo "Configuration par défaut:"
echo "  - Frais d'achat: 10% (modifiable dans /achats)"
