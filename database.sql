CREATE DATABASE IF NOT EXISTS bloomendstich_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bloomendstich_db;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NULL,
  medium_price DECIMAL(10,2) NOT NULL,
  large_price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_products_category (category), INDEX idx_products_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(40) NOT NULL UNIQUE,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(190) NULL,
  city VARCHAR(100) NOT NULL,
  address TEXT NOT NULL,
  notes TEXT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash on Delivery',
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('Pending','Confirmed','Processing','Shipped','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_status (status), INDEX idx_orders_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NULL,
  product_name VARCHAR(180) NOT NULL,
  size VARCHAR(20) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account. Change the password after the first login.
INSERT INTO admins (name,email,password_hash) VALUES
('Store Admin','admin@bloomendstich.com','$2y$12$ycKbhPV7Hl2dEi7UticbYeHUjhs5Y3uKxpTWwgE5sM4.iIdI3On7.')
ON DUPLICATE KEY UPDATE email=VALUES(email);

-- Initial products and editable sample prices (PKR).
INSERT INTO products (name,category,description,medium_price,large_price,image,stock,is_featured,status) VALUES
('Strawberry Bottle Holder','Bags & Pouches','A cheerful handmade holder for your everyday water bottle.',2200,3100,'assets/images/strawberry-bottle-holder.jpg',18,1,'active'),
('Sunflower Crochet Bag','Bags & Pouches','A bright sunflower statement bag, made to bring sunshine wherever you go.',3800,5200,'assets/images/hero-sunflower-bag.jpg',12,1,'active'),
('Burgundy Crossbody Bag','Bags & Pouches','A rich burgundy crochet crossbody for an easy everyday look.',3500,4700,'assets/images/burgundy-crossbody.jpg',10,0,'active'),
('Crochet Bow Hair Clips','Hair & Jewellery','Sweet handmade bows for a playful finishing touch.',850,1200,'assets/images/bow-hair-clips.jpg',30,1,'active'),
('Baby Knit Cardigan','Wearables','A soft and cosy handmade cardigan with a lovely classic finish.',4200,5800,'assets/images/baby-knit-cardigan.jpg',8,0,'active'),
('Rose Crochet Bouquet','Flowers & Gifts','A keepsake bouquet of crochet roses that stays lovely for years.',2800,3900,'assets/images/rose-bouquet.jpg',14,1,'active'),
('Crochet Flower Coaster Set','Flowers & Gifts','Pretty flower coasters to add a handmade touch to your table.',900,1350,'assets/images/crochet-flower-coaster.jpg',25,0,'active'),
('Daisy Hair Garland','Hair & Jewellery','A delicate daisy garland for celebrations, photos and sunny days.',1200,1800,'assets/images/daisy-hair-garland.jpg',18,0,'active'),
('Green Flower Purse','Bags & Pouches','A petite green purse with sweet floral detailing.',3300,4500,'assets/images/green-flower-purse.jpg',9,0,'active'),
('Crochet Floral Blanket','Wearables','A cosy floral blanket made with colourful crochet details.',6500,8500,'assets/images/crochet-floral-blanket.jpg',5,0,'active'),
('Handmade Flower Crown','Hair & Jewellery','A colourful flower crown for special moments and playful styling.',1400,1900,'assets/images/flower-crown.jpg',15,0,'active'),
('Floral Crochet Cardigan','Wearables','A statement floral cardigan with soft handmade texture.',5200,6900,'assets/images/floral-cardigan.jpg',6,1,'active'),
('Fingerless Crochet Gloves','Wearables','Cosy fingerless gloves that keep your hands warm and free.',1700,2300,'assets/images/fingerless-gloves.jpg',16,0,'active'),
('Rose Crochet Earrings','Hair & Jewellery','Lightweight handmade rose earrings for a lovely little detail.',950,1400,'assets/images/rose-earrings.jpg',24,0,'active'),
('Flower Crochet Earrings','Hair & Jewellery','Bright flower earrings made to add a pop of colour.',950,1400,'assets/images/flower-earrings.jpg',24,0,'active'),
('Blush Crochet Shoulder Bag','Bags & Pouches','A soft blush bag with a sweet shape and handmade charm.',3600,4900,'assets/images/blush-crochet-bag.jpg',10,0,'active'),
('Sunflower Crochet Cuffs','Hair & Jewellery','Little sunflower cuffs with a cheerful handmade finish.',1100,1600,'assets/images/sunflower-cuffs.jpg',20,0,'active'),
('Bow Crossbody Bag','Bags & Pouches','A playful bow-detail crossbody bag for your everyday essentials.',3900,5400,'assets/images/bow-crossbody-bag.jpg',8,1,'active'),
('Floral Crossbody Pouch','Bags & Pouches','A pretty floral pouch to carry your little everyday essentials.',3200,4300,'assets/images/floral-crossbody-pouch.jpg',10,0,'active'),
('Crochet Flower Bouquet','Flowers & Gifts','A colourful bouquet of handmade flowers — a gift to keep forever.',2700,3800,'assets/images/crochet-flower-bouquet.jpg',12,1,'active'),
('Crochet Scrunchies Set','Hair & Jewellery','Soft crochet scrunchies that are gentle and pretty.',650,950,'assets/images/crochet-scrunchies.jpg',35,0,'active'),
('Pearl-Trimmed Crochet Clutch','Bags & Pouches','An elegant handmade clutch finished with delicate pearl details.',2900,3900,'assets/images/pearl-trimmed-clutch.jpg',8,0,'active'),
('Daisy Phone Sling','Bags & Pouches','A handy phone sling with a sweet daisy detail.',2200,3100,'assets/images/daisy-phone-sling.jpg',15,1,'active'),
('Floral Crochet Necklace','Hair & Jewellery','A colourful floral necklace for a soft handmade statement.',1300,1800,'assets/images/floral-necklace.jpg',16,0,'active'),
('Sunflower Hair Braid','Hair & Jewellery','A sunny crochet hair braid for a joyful pop of colour.',1400,1950,'assets/images/sunflower-hair-braid.jpg',12,0,'active'),
('Cosy Crochet Scarf','Wearables','A cosy handmade scarf to wrap yourself in a little colour.',2700,3700,'assets/images/cozy-crochet-scarf.jpg',10,0,'active'),
('Mushroom Bag Charms','Hair & Jewellery','Cute handmade mushroom charms for bags, keys and gifts.',850,1250,'assets/images/mushroom-charms.jpg',30,0,'active'),
('Crochet Market Tote','Bags & Pouches','A roomy handmade tote for market trips and everyday errands.',3200,4400,'assets/images/crochet-market-tote.jpg',9,0,'active'),
('Flower Crochet Bracelet','Hair & Jewellery','A delicate handmade flower bracelet with a cheerful finish.',950,1400,'assets/images/flower-bracelet.jpg',20,0,'active'),
('Sunflower Mini Bag','Bags & Pouches','A charming mini bag with a bright sunflower-inspired look.',2600,3600,'assets/images/sunflower-mini-bag.jpg',12,1,'active')
ON DUPLICATE KEY UPDATE name=VALUES(name);