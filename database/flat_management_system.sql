-- Flat Management System Database
-- Multi-Tenant Architecture with Laravel

-- This file contains the database structure and sample data
-- Run after Laravel migrations to ensure proper setup

-- Set foreign key checks
SET FOREIGN_KEY_CHECKS=0;

-- Additional indexes for performance optimization
CREATE INDEX idx_bills_status_due_date ON bills(status, due_date);
CREATE INDEX idx_bills_flat_month ON bills(flat_id, month);
CREATE INDEX idx_flats_building_tenant ON flats(building_id, tenant_id);
CREATE INDEX idx_buildings_owner_tenant ON buildings(house_owner_id, tenant_id);

-- Create a view for bill summaries
CREATE VIEW bill_summary AS
SELECT
    b.id,
    bu.name as building_name,
    f.flat_number,
    f.flat_owner_name,
    bc.name as category_name,
    b.month,
    b.amount,
    b.due_amount,
    (b.amount + b.due_amount) as total_amount,
    b.status,
    b.due_date,
    b.paid_date,
    ho.name as house_owner_name,
    ho.email as house_owner_email
FROM bills b
         JOIN flats f ON b.flat_id = f.id
         JOIN buildings bu ON f.building_id = bu.id
         JOIN users ho ON bu.house_owner_id = ho.id
         JOIN bill_categories bc ON b.bill_category_id = bc.id
ORDER BY b.created_at DESC;

-- Create a view for overdue bills
CREATE VIEW overdue_bills AS
SELECT *
FROM bill_summary
WHERE status = 'unpaid'
  AND due_date < CURDATE();

-- Trigger to automatically update bill status to overdue
DELIMITER $$
CREATE TRIGGER update_overdue_bills
    BEFORE UPDATE ON bills
    FOR EACH ROW
BEGIN
    IF NEW.status = 'unpaid' AND NEW.due_date < CURDATE() THEN
        SET NEW.status = 'overdue';
END IF;
END$$
DELIMITER ;

-- Stored procedure to calculate total revenue for a house owner
DELIMITER $$
CREATE PROCEDURE GetHouseOwnerRevenue(IN owner_id INT, OUT total_revenue DECIMAL(10,2))
BEGIN
SELECT COALESCE(SUM(b.amount), 0) INTO total_revenue
FROM bills b
         JOIN flats f ON b.flat_id = f.id
         JOIN buildings bu ON f.building_id = bu.id
WHERE bu.house_owner_id = owner_id
  AND b.status = 'paid';
END$$
DELIMITER ;

SET FOREIGN_KEY_CHECKS=1;
