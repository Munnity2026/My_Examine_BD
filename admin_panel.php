<?php
session_start();
require_once 'db.php';

// Проверка авторизации
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = '';
$message_type = '';
$current_tab = $_GET['tab'] ?? 'orders';

// ==========================================
// ОБРАБОТКА ДЕЙСТВИЙ (CRUD)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // === ЗАКАЗЫ ===
    if ($_POST['action'] == 'edit_order') {
        $_SESSION['edit_order_id'] = (int)$_POST['order_id'];
        $current_tab = 'orders';
    }
    elseif ($_POST['action'] == 'save_order') {
        $order_id = (int)$_POST['order_id'];
        $total_cost = (float)$_POST['total_cost'];
        try {
            $stmt = $pdo->prepare("UPDATE orders SET total_cost = ? WHERE id = ?");
            $stmt->execute([$total_cost, $order_id]);
            $message = "✅ Заказ #$order_id обновлен";
            $message_type = 'success';
            unset($_SESSION['edit_order_id']);
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'orders';
    }
    elseif ($_POST['action'] == 'cancel_edit_order') {
        unset($_SESSION['edit_order_id']);
        $current_tab = 'orders';
    }
    elseif ($_POST['action'] == 'delete_order') {
        $order_id = (int)$_POST['order_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$order_id]);
            $message = "✅ Заказ #$order_id удален";
            $message_type = 'success';
            unset($_SESSION['edit_order_id']);
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'orders';
    }
    
    // === КЛИЕНТЫ ===
    elseif ($_POST['action'] == 'add_client') {
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($first_name)) {
            $message = "❌ Имя обязательно для заполнения";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO clients (first_name, last_name, phone) VALUES (?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $phone]);
                $message = "✅ Клиент добавлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'clients';
    }
    elseif ($_POST['action'] == 'edit_client') {
        $client_id = (int)$_POST['client_id'];
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($first_name)) {
            $message = "❌ Имя обязательно для заполнения";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE clients SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
                $stmt->execute([$first_name, $last_name, $phone, $client_id]);
                $message = "✅ Клиент обновлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'clients';
    }
    elseif ($_POST['action'] == 'delete_client') {
        $client_id = (int)$_POST['client_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE client_id = ?");
            $stmt->execute([$client_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить клиента: у него есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
                $stmt->execute([$client_id]);
                $message = "✅ Клиент удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'clients';
    }
    
    // === ОПРАВЫ ===
    elseif ($_POST['action'] == 'add_frame') {
        $model_name = trim($_POST['model_name'] ?? '');
        $price = $_POST['price'] ?? null;
        $supplier_id = $_POST['supplier_id'] ?? null;
        if (empty($model_name)) {
            $message = "❌ Название модели обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO frames (model_name, price, supplier_id) VALUES (?, ?, ?)");
                $stmt->execute([$model_name, $price, $supplier_id]);
                $message = "✅ Оправа добавлена";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'frames';
    }
    elseif ($_POST['action'] == 'edit_frame') {
        $frame_id = (int)$_POST['frame_id'];
        $model_name = trim($_POST['model_name'] ?? '');
        $price = $_POST['price'] ?? null;
        $supplier_id = $_POST['supplier_id'] ?? null;
        if (empty($model_name)) {
            $message = "❌ Название модели обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE frames SET model_name = ?, price = ?, supplier_id = ? WHERE id = ?");
                $stmt->execute([$model_name, $price, $supplier_id, $frame_id]);
                $message = "✅ Оправа обновлена";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'frames';
    }
    elseif ($_POST['action'] == 'delete_frame') {
        $frame_id = (int)$_POST['frame_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE frame_id = ?");
            $stmt->execute([$frame_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить оправу: есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM frames WHERE id = ?");
                $stmt->execute([$frame_id]);
                $message = "✅ Оправа удалена";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'frames';
    }
    
    // === ЛИНЗЫ ===
    elseif ($_POST['action'] == 'add_lens') {
        $name = trim($_POST['name'] ?? '');
        $price = $_POST['price'] ?? null;
        $supplier_id = $_POST['supplier_id'] ?? null;
        if (empty($name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO lenses (name, price, supplier_id) VALUES (?, ?, ?)");
                $stmt->execute([$name, $price, $supplier_id]);
                $message = "✅ Линзы добавлены";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'lenses';
    }
    elseif ($_POST['action'] == 'edit_lens') {
        $lens_id = (int)$_POST['lens_id'];
        $name = trim($_POST['name'] ?? '');
        $price = $_POST['price'] ?? null;
        $supplier_id = $_POST['supplier_id'] ?? null;
        if (empty($name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE lenses SET name = ?, price = ?, supplier_id = ? WHERE id = ?");
                $stmt->execute([$name, $price, $supplier_id, $lens_id]);
                $message = "✅ Линзы обновлены";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'lenses';
    }
    elseif ($_POST['action'] == 'delete_lens') {
        $lens_id = (int)$_POST['lens_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE lens_id = ?");
            $stmt->execute([$lens_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить линзы: есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM lenses WHERE id = ?");
                $stmt->execute([$lens_id]);
                $message = "✅ Линзы удалены";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'lenses';
    }
    
    // === ОПТИКИ (сотрудники) ===
    elseif ($_POST['action'] == 'add_optician') {
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $qualification = trim($_POST['qualification'] ?? '');
        $salary = $_POST['salary'] ?? null;
        $store_id = $_POST['store_id'] ?? null;
        if (empty($first_name)) {
            $message = "❌ Имя обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO opticians (first_name, last_name, qualification, salary, store_id) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $qualification, $salary, $store_id]);
                $message = "✅ Сотрудник добавлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'opticians';
    }
    elseif ($_POST['action'] == 'edit_optician') {
        $optician_id = (int)$_POST['optician_id'];
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $qualification = trim($_POST['qualification'] ?? '');
        $salary = $_POST['salary'] ?? null;
        $store_id = $_POST['store_id'] ?? null;
        if (empty($first_name)) {
            $message = "❌ Имя обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE opticians SET first_name = ?, last_name = ?, qualification = ?, salary = ?, store_id = ? WHERE id = ?");
                $stmt->execute([$first_name, $last_name, $qualification, $salary, $store_id, $optician_id]);
                $message = "✅ Сотрудник обновлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'opticians';
    }
    elseif ($_POST['action'] == 'delete_optician') {
        $optician_id = (int)$_POST['optician_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE optician_id = ?");
            $stmt->execute([$optician_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить: есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM opticians WHERE id = ?");
                $stmt->execute([$optician_id]);
                $message = "✅ Сотрудник удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'opticians';
    }
    
    // === САЛОНЫ (stores) ===
    elseif ($_POST['action'] == 'add_store') {
        $working_hours = trim($_POST['working_hours'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        try {
            $stmt = $pdo->prepare("INSERT INTO stores (working_hours, phone, address) VALUES (?, ?, ?)");
            $stmt->execute([$working_hours, $phone, $address]);
            $message = "✅ Салон добавлен";
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'stores';
    }
    elseif ($_POST['action'] == 'edit_store') {
        $store_id = (int)$_POST['store_id'];
        $working_hours = trim($_POST['working_hours'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        try {
            $stmt = $pdo->prepare("UPDATE stores SET working_hours = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->execute([$working_hours, $phone, $address, $store_id]);
            $message = "✅ Салон обновлен";
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'stores';
    }
    elseif ($_POST['action'] == 'delete_store') {
        $store_id = (int)$_POST['store_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM opticians WHERE store_id = ?");
            $stmt->execute([$store_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить: есть сотрудники (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM stores WHERE id = ?");
                $stmt->execute([$store_id]);
                $message = "✅ Салон удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'stores';
    }
    
    // === ПОСТАВЩИКИ (suppliers) ===
    elseif ($_POST['action'] == 'add_supplier') {
        $company_name = trim($_POST['company_name'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($company_name)) {
            $message = "❌ Название компании обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO suppliers (company_name, city, phone) VALUES (?, ?, ?)");
                $stmt->execute([$company_name, $city, $phone]);
                $message = "✅ Поставщик добавлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'suppliers';
    }
    elseif ($_POST['action'] == 'edit_supplier') {
        $supplier_id = (int)$_POST['supplier_id'];
        $company_name = trim($_POST['company_name'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($company_name)) {
            $message = "❌ Название компании обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE suppliers SET company_name = ?, city = ?, phone = ? WHERE id = ?");
                $stmt->execute([$company_name, $city, $phone, $supplier_id]);
                $message = "✅ Поставщик обновлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'suppliers';
    }
    elseif ($_POST['action'] == 'delete_supplier') {
        $supplier_id = (int)$_POST['supplier_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM frames WHERE supplier_id = ?");
            $stmt->execute([$supplier_id]);
            $result = $stmt->fetch();
            $count = $result['count'];
            
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM lenses WHERE supplier_id = ?");
            $stmt->execute([$supplier_id]);
            $result = $stmt->fetch();
            $count += $result['count'];
            
            if ($count > 0) {
                $message = "❌ Нельзя удалить: есть товары (#" . $count . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
                $stmt->execute([$supplier_id]);
                $message = "✅ Поставщик удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'suppliers';
    }
    
    // === ТИПЫ ПРОДУКТОВ (product_types) ===
    elseif ($_POST['action'] == 'add_product_type') {
        $type_name = trim($_POST['type_name'] ?? '');
        if (empty($type_name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO product_types (type_name) VALUES (?)");
                $stmt->execute([$type_name]);
                $message = "✅ Тип продукта добавлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'product_types';
    }
    elseif ($_POST['action'] == 'edit_product_type') {
        $product_type_id = (int)$_POST['product_type_id'];
        $type_name = trim($_POST['type_name'] ?? '');
        if (empty($type_name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE product_types SET type_name = ? WHERE id = ?");
                $stmt->execute([$type_name, $product_type_id]);
                $message = "✅ Тип продукта обновлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'product_types';
    }
    elseif ($_POST['action'] == 'delete_product_type') {
        $product_type_id = (int)$_POST['product_type_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE product_type_id = ?");
            $stmt->execute([$product_type_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить: есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM product_types WHERE id = ?");
                $stmt->execute([$product_type_id]);
                $message = "✅ Тип продукта удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'product_types';
    }
    
    // === ПРОЧИЕ ТОВАРЫ (other_items) ===
    elseif ($_POST['action'] == 'add_other_item') {
        $item_name = trim($_POST['item_name'] ?? '');
        $price = $_POST['price'] ?? null;
        if (empty($item_name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO other_items (item_name, price) VALUES (?, ?)");
                $stmt->execute([$item_name, $price]);
                $message = "✅ Товар добавлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'other_items';
    }
    elseif ($_POST['action'] == 'edit_other_item') {
        $item_id = (int)$_POST['item_id'];
        $item_name = trim($_POST['item_name'] ?? '');
        $price = $_POST['price'] ?? null;
        if (empty($item_name)) {
            $message = "❌ Название обязательно";
            $message_type = 'error';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE other_items SET item_name = ?, price = ? WHERE id = ?");
                $stmt->execute([$item_name, $price, $item_id]);
                $message = "✅ Товар обновлен";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "❌ Ошибка: " . $e->getMessage();
                $message_type = 'error';
            }
        }
        $current_tab = 'other_items';
    }
    elseif ($_POST['action'] == 'delete_other_item') {
        $item_id = (int)$_POST['item_id'];
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE other_item_id = ?");
            $stmt->execute([$item_id]);
            $result = $stmt->fetch();
            if ($result['count'] > 0) {
                $message = "❌ Нельзя удалить: есть заказы (#" . $result['count'] . ")";
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("DELETE FROM other_items WHERE id = ?");
                $stmt->execute([$item_id]);
                $message = "✅ Товар удален";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
        $current_tab = 'other_items';
    }
	
	// === UPDATE: Массовое увеличение зарплат ===
	elseif ($_POST['action'] == 'bulk_increase_salary') {
    $percentage = (float)($_POST['percentage'] ?? 0);
    $selected_ids = $_POST['selected_opticians'] ?? [];
    
    if (empty($selected_ids)) {
        $message = "❌ Выберите хотя бы одного сотрудника для изменения зарплаты";
        $message_type = 'error';
    } elseif ($percentage <= 0) {
        $message = "❌ Процент увеличения должен быть больше 0";
        $message_type = 'error';
    } else {
        try {
            $pdo->beginTransaction();
            $count = 0;
            foreach ($selected_ids as $optician_id) {
                $optician_id = (int)$optician_id;
                $stmt = $pdo->prepare("UPDATE opticians SET salary = salary * (1 + ?/100) WHERE id = ?");
                $stmt->execute([$percentage, $optician_id]);
                $count += $stmt->rowCount();
            }
            $pdo->commit();
            $message = "✅ Зарплата увеличена на {$percentage}% для {$count} сотрудник(ов)";
            $message_type = 'success';
        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "❌ Ошибка: " . $e->getMessage();
            $message_type = 'error';
        }
    }
    $current_tab = 'opticians';
}
	
}

// ==========================================
// ПОЛУЧЕНИЕ ДАННЫХ ИЗ БД
// ==========================================
$all_clients = $pdo->query("SELECT * FROM clients ORDER BY last_name, first_name")->fetchAll();
$all_frames = $pdo->query("SELECT f.*, s.company_name as supplier_name FROM frames f LEFT JOIN suppliers s ON f.supplier_id = s.id ORDER BY f.model_name")->fetchAll();
$all_lenses = $pdo->query("SELECT l.*, s.company_name as supplier_name FROM lenses l LEFT JOIN suppliers s ON l.supplier_id = s.id ORDER BY l.name")->fetchAll();
$all_opticians = $pdo->query("SELECT o.*, s.address as store_address FROM opticians o LEFT JOIN stores s ON o.store_id = s.id ORDER BY o.last_name, o.first_name")->fetchAll();
$all_stores = $pdo->query("SELECT * FROM stores ORDER BY address")->fetchAll();
$all_suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY company_name")->fetchAll();
$all_product_types = $pdo->query("SELECT * FROM product_types ORDER BY type_name")->fetchAll();
$all_other_items = $pdo->query("SELECT * FROM other_items ORDER BY item_name")->fetchAll();
$all_orders = $pdo->query("
    SELECT o.*, 
           CONCAT(c.first_name, ' ', c.last_name) as client_name,
           f.model_name as frame_name,
           l.name as lens_name,
           pt.type_name as product_type_name,
           oi.item_name as other_item_name
    FROM orders o 
    LEFT JOIN clients c ON o.client_id = c.id 
    LEFT JOIN frames f ON o.frame_id = f.id
    LEFT JOIN lenses l ON o.lens_id = l.id
    LEFT JOIN product_types pt ON o.product_type_id = pt.id
    LEFT JOIN other_items oi ON o.other_item_id = oi.id
    ORDER BY o.order_date DESC
")->fetchAll();

$edit_order_id = $_SESSION['edit_order_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Административная панель - Оптика Vision</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #0284c7; }
        .header { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .section { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #0284c7; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { padding: 6px 12px; background: #0284c7; color: white; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block; font-size: 13px; margin: 2px; }
        .btn:hover { background: #0369a1; }
        .btn-danger { background: #d9534f; }
        .btn-danger:hover { background: #c9302c; }
        .btn-warning { background: #f0ad4e; }
        .btn-warning:hover { background: #ec971f; }
        .btn-success { background: #4a9f50; }
        .btn-success:hover { background: #3d8b40; }
        .btn-small { padding: 4px 8px; font-size: 12px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .form-inline { display: inline-flex; gap: 10px; align-items: center; }
        .message { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .message-success { background: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6; }
        .message-error { background: #f2dede; color: #a94442; border: 1px solid #ebccd1; }
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .tab { padding: 10px 20px; background: #e0e0e0; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block; }
        .tab.active { background: #0284c7; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: 50px auto; max-height: 90vh; overflow-y: auto; }
        .close-modal { float: right; font-size: 28px; cursor: pointer; color: #999; }
        .close-modal:hover { color: #000; }
        .required-mark { color: #d9534f; font-weight: bold; }
        input[disabled] { background-color: #e0e0e0; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 Административная панель</h1>
            <div>
                <span>👤 <?= htmlspecialchars($_SESSION['admin_login']) ?></span>
                <a href="admin_logout.php" class="btn btn-danger" style="margin-left: 10px;">Выйти</a>
            </div>
        </div>
        
        <?php if ($message) : ?>
            <div class="message message-<?= $message_type ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <!-- Вкладки -->
        <div class="tabs">
            <a href="?tab=orders" class="tab <?= $current_tab == 'orders' ? 'active' : '' ?>">📦 Заказы</a>
            <a href="?tab=clients" class="tab <?= $current_tab == 'clients' ? 'active' : '' ?>">👥 Клиенты</a>
            <a href="?tab=frames" class="tab <?= $current_tab == 'frames' ? 'active' : '' ?>">👓 Оправы</a>
            <a href="?tab=lenses" class="tab <?= $current_tab == 'lenses' ? 'active' : '' ?>">👁️ Линзы</a>
            <a href="?tab=opticians" class="tab <?= $current_tab == 'opticians' ? 'active' : '' ?>">👨‍⚕️ Оптики</a>
            <a href="?tab=stores" class="tab <?= $current_tab == 'stores' ? 'active' : '' ?>">🏢 Салоны</a>
            <a href="?tab=suppliers" class="tab <?= $current_tab == 'suppliers' ? 'active' : '' ?>">🏭 Поставщики</a>
            <a href="?tab=product_types" class="tab <?= $current_tab == 'product_types' ? 'active' : '' ?>">📋 Типы услуг</a>
            <a href="?tab=other_items" class="tab <?= $current_tab == 'other_items' ? 'active' : '' ?>">🛍️ Прочие товары</a>
        </div>
        
        <!-- Вкладка: Заказы -->
        <div id="orders" class="tab-content <?= $current_tab == 'orders' ? 'active' : '' ?>">
            <div class="section">
                <h2>📦 Все заказы</h2>
                <table>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Дата</th>
                            <th>Товары</th>
                            <th>Сумма</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_orders as $order) : ?>
                        <?php $is_editing = ($edit_order_id == $order['id']); ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['client_name'] ?? 'Не указан') ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                            <td>
                                <?= htmlspecialchars($order['frame_name'] ?? '') ?>
                                <?= $order['frame_name'] && $order['lens_name'] ? ' + ' : '' ?>
                                <?= htmlspecialchars($order['lens_name'] ?? '') ?>
                                <?= ($order['frame_name'] || $order['lens_name']) && $order['product_type_name'] ? ' / ' : '' ?>
                                <?= htmlspecialchars($order['product_type_name'] ?? '') ?>
                                <?= ($order['frame_name'] || $order['lens_name'] || $order['product_type_name']) && $order['other_item_name'] ? ' / ' : '' ?>
                                <?= htmlspecialchars($order['other_item_name'] ?? '') ?>
                            </td>
                            <td>
                                <?php if ($is_editing) : ?>
                                    <form method="POST" id="edit_order_form_<?= $order['id'] ?>">
                                        <input type="hidden" name="action" value="save_order">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="number" name="total_cost" value="<?= $order['total_cost'] ?>" step="0.01" style="width: 120px;" required>
                                    </form>
                                <?php else : ?>
                                    <?= number_format($order['total_cost'], 2, ',', ' ') ?> ₽
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($is_editing) : ?>
                                    <button type="submit" form="edit_order_form_<?= $order['id'] ?>" class="btn btn-success btn-small">✅ Сохранить</button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="cancel_edit_order">
                                        <button type="submit" class="btn btn-warning btn-small">❌ Отмена</button>
                                    </form>
                                <?php else : ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="edit_order">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <button type="submit" class="btn btn-warning btn-small">✏️ Редактировать</button>
                                    </form>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete_order">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($all_orders)) : ?>
                            <tr><td colspan="6" style="text-align: center;">Нет заказов</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Клиенты -->
        <div id="clients" class="tab-content <?= $current_tab == 'clients' ? 'active' : '' ?>">
            <div class="section">
                <h2>👥 Все клиенты</h2>
                <button class="btn" onclick="document.getElementById('addClientModal').style.display='block'">➕ Добавить клиента</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Фамилия</th>
                            <th>Телефон</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_clients as $client) : ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= htmlspecialchars($client['first_name']) ?></td>
                            <td><?= htmlspecialchars($client['last_name']) ?></td>
                            <td><?= htmlspecialchars($client['phone']) ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_client_id").value=<?= $client['id'] ?>;document.getElementById("edit_first_name").value="<?= htmlspecialchars($client['first_name']) ?>";document.getElementById("edit_last_name").value="<?= htmlspecialchars($client['last_name']) ?>";document.getElementById("edit_phone").value="<?= htmlspecialchars($client['phone']) ?>";document.getElementById("editClientModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_client">
                                    <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Оправы -->
        <div id="frames" class="tab-content <?= $current_tab == 'frames' ? 'active' : '' ?>">
            <div class="section">
                <h2>👓 Оправы</h2>
                <button class="btn" onclick="document.getElementById('addFrameModal').style.display='block'">➕ Добавить оправу</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Модель</th>
                            <th>Цена</th>
                            <th>Поставщик</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_frames as $frame) : ?>
                        <tr>
                            <td><?= $frame['id'] ?></td>
                            <td><?= htmlspecialchars($frame['model_name']) ?></td>
                            <td><?= number_format($frame['price'], 2, ',', ' ') ?> ₽</td>
                            <td><?= htmlspecialchars($frame['supplier_name'] ?? '-') ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_frame_id").value=<?= $frame['id'] ?>;document.getElementById("edit_model_name").value="<?= htmlspecialchars($frame['model_name']) ?>";document.getElementById("edit_frame_price").value=<?= $frame['price'] ?>;document.getElementById("edit_frame_supplier").value=<?= $frame['supplier_id'] ?>;document.getElementById("editFrameModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_frame">
                                    <input type="hidden" name="frame_id" value="<?= $frame['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Линзы -->
        <div id="lenses" class="tab-content <?= $current_tab == 'lenses' ? 'active' : '' ?>">
            <div class="section">
                <h2>👁️ Линзы</h2>
                <button class="btn" onclick="document.getElementById('addLensModal').style.display='block'">➕ Добавить линзы</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Поставщик</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_lenses as $lens) : ?>
                        <tr>
                            <td><?= $lens['id'] ?></td>
                            <td><?= htmlspecialchars($lens['name']) ?></td>
                            <td><?= number_format($lens['price'], 2, ',', ' ') ?> ₽</td>
                            <td><?= htmlspecialchars($lens['supplier_name'] ?? '-') ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_lens_id").value=<?= $lens['id'] ?>;document.getElementById("edit_lens_name").value="<?= htmlspecialchars($lens['name']) ?>";document.getElementById("edit_lens_price").value=<?= $lens['price'] ?>;document.getElementById("edit_lens_supplier").value=<?= $lens['supplier_id'] ?>;document.getElementById("editLensModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_lens">
                                    <input type="hidden" name="lens_id" value="<?= $lens['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
		<!-- Вкладка: Оптики -->
		<div id="opticians" class="tab-content <?= $current_tab == 'opticians' ? 'active' : '' ?>">
			<div class="section">
				<h2>👨‍⚕️ Сотрудники (оптики)</h2>
				
				<!-- ФОРМА МАССОВОГО ИЗМЕНЕНИЯ ЗАРПЛАТ -->
				<form method="POST" id="bulkSalaryForm" style="margin-bottom: 15px;">
					<input type="hidden" name="action" value="bulk_increase_salary">
					<div class="bulk-action">
						<label><strong>Массовое изменение зарплат:</strong></label>
						<input type="number" name="percentage" step="0.1" min="0.1" placeholder="%" style="width: 80px;" required>
						<button type="submit" class="btn btn-success">📈 Увеличить зарплату на %</button>
						<small style="color: #666; margin-left: 10px;">Отметьте чекбоксами сотрудников ниже</small>
					</div>
				</form>
				
				<button class="btn" onclick="document.getElementById('addOpticianModal').style.display='block'">➕ Добавить сотрудника</button>
				
				<table>
					<thead>
						<tr>
							<th><input type="checkbox" id="selectAllOpticians" onclick="toggleAllCheckboxes(this, 'optician-checkbox')"></th>
							<th>ID</th>
							<th>Имя</th>
							<th>Фамилия</th>
							<th>Квалификация</th>
							<th>Зарплата</th>
							<th>Салон</th>
							<th>Действия</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($all_opticians as $optician) : ?>
						<tr>
							<td>
								<input type="checkbox" name="selected_opticians[]" value="<?= $optician['id'] ?>" class="optician-checkbox" form="bulkSalaryForm">
							</td>
							<td><?= $optician['id'] ?></td>
							<td><?= htmlspecialchars($optician['first_name']) ?></td>
							<td><?= htmlspecialchars($optician['last_name']) ?></td>
							<td><?= htmlspecialchars($optician['qualification']) ?></td>
							<td><?= number_format($optician['salary'], 2, ',', ' ') ?> ₽</td>
							<td><?= htmlspecialchars($optician['store_address'] ?? '-') ?></td>
							<td>
								<button class="btn btn-warning btn-small" onclick='document.getElementById("edit_optician_id").value=<?= $optician['id'] ?>;document.getElementById("edit_optician_first_name").value="<?= htmlspecialchars($optician['first_name']) ?>";document.getElementById("edit_optician_last_name").value="<?= htmlspecialchars($optician['last_name']) ?>";document.getElementById("edit_optician_qualification").value="<?= htmlspecialchars($optician['qualification']) ?>";document.getElementById("edit_optician_salary").value=<?= $optician['salary'] ?>;document.getElementById("edit_optician_store").value=<?= $optician['store_id'] ?? '' ?>;document.getElementById("editOpticianModal").style.display="block"'>✏️ Редактировать</button>
								<form method="POST" style="display: inline;">
									<input type="hidden" name="action" value="delete_optician">
									<input type="hidden" name="optician_id" value="<?= $optician['id'] ?>">
									<button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
								</form>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
        
        <!-- Вкладка: Салоны -->
        <div id="stores" class="tab-content <?= $current_tab == 'stores' ? 'active' : '' ?>">
            <div class="section">
                <h2>🏢 Салоны</h2>
                <button class="btn" onclick="document.getElementById('addStoreModal').style.display='block'">➕ Добавить салон</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Адрес</th>
                            <th>Телефон</th>
                            <th>Часы работы</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_stores as $store) : ?>
                        <tr>
                            <td><?= $store['id'] ?></td>
                            <td><?= htmlspecialchars($store['address']) ?></td>
                            <td><?= htmlspecialchars($store['phone']) ?></td>
                            <td><?= htmlspecialchars($store['working_hours']) ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_store_id").value=<?= $store['id'] ?>;document.getElementById("edit_store_address").value="<?= htmlspecialchars($store['address']) ?>";document.getElementById("edit_store_phone").value="<?= htmlspecialchars($store['phone']) ?>";document.getElementById("edit_store_hours").value="<?= htmlspecialchars($store['working_hours']) ?>";document.getElementById("editStoreModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_store">
                                    <input type="hidden" name="store_id" value="<?= $store['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Поставщики -->
        <div id="suppliers" class="tab-content <?= $current_tab == 'suppliers' ? 'active' : '' ?>">
            <div class="section">
                <h2>🏭 Поставщики</h2>
                <button class="btn" onclick="document.getElementById('addSupplierModal').style.display='block'">➕ Добавить поставщика</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Компания</th>
                            <th>Город</th>
                            <th>Телефон</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_suppliers as $supplier) : ?>
                        <tr>
                            <td><?= $supplier['id'] ?></td>
                            <td><?= htmlspecialchars($supplier['company_name']) ?></td>
                            <td><?= htmlspecialchars($supplier['city']) ?></td>
                            <td><?= htmlspecialchars($supplier['phone']) ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_supplier_id").value=<?= $supplier['id'] ?>;document.getElementById("edit_supplier_company").value="<?= htmlspecialchars($supplier['company_name']) ?>";document.getElementById("edit_supplier_city").value="<?= htmlspecialchars($supplier['city']) ?>";document.getElementById("edit_supplier_phone").value="<?= htmlspecialchars($supplier['phone']) ?>";document.getElementById("editSupplierModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_supplier">
                                    <input type="hidden" name="supplier_id" value="<?= $supplier['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Типы продуктов -->
        <div id="product_types" class="tab-content <?= $current_tab == 'product_types' ? 'active' : '' ?>">
            <div class="section">
                <h2>📋 Типы услуг/продуктов</h2>
                <button class="btn" onclick="document.getElementById('addProductTypeModal').style.display='block'">➕ Добавить тип</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_product_types as $pt) : ?>
                        <tr>
                            <td><?= $pt['id'] ?></td>
                            <td><?= htmlspecialchars($pt['type_name']) ?></td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_product_type_id").value=<?= $pt['id'] ?>;document.getElementById("edit_product_type_name").value="<?= htmlspecialchars($pt['type_name']) ?>";document.getElementById("editProductTypeModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_product_type">
                                    <input type="hidden" name="product_type_id" value="<?= $pt['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Вкладка: Прочие товары -->
        <div id="other_items" class="tab-content <?= $current_tab == 'other_items' ? 'active' : '' ?>">
            <div class="section">
                <h2>🛍️ Прочие товары</h2>
                <button class="btn" onclick="document.getElementById('addOtherItemModal').style.display='block'">➕ Добавить товар</button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_other_items as $item) : ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><?= htmlspecialchars($item['item_name']) ?></td>
                            <td><?= number_format($item['price'], 2, ',', ' ') ?> ₽</td>
                            <td>
                                <button class="btn btn-warning btn-small" onclick='document.getElementById("edit_other_item_id").value=<?= $item['id'] ?>;document.getElementById("edit_other_item_name").value="<?= htmlspecialchars($item['item_name']) ?>";document.getElementById("edit_other_item_price").value=<?= $item['price'] ?>;document.getElementById("editOtherItemModal").style.display="block"'>✏️ Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_other_item">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- МОДАЛЬНЫЕ ОКНА (добавление/редактирование) -->
        <!-- Клиенты -->
        <div id="addClientModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addClientModal').style.display='none'">&times;</span>
                <h2>➕ Добавить клиента</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_client">
                    <div class="form-group"><label>Имя <span class="required-mark">*</span></label><input type="text" name="first_name" required></div>
                    <div class="form-group"><label>Фамилия</label><input type="text" name="last_name"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone"></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editClientModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editClientModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать клиента</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_client">
                    <input type="hidden" name="client_id" id="edit_client_id">
                    <div class="form-group"><label>Имя <span class="required-mark">*</span></label><input type="text" name="first_name" id="edit_first_name" required></div>
                    <div class="form-group"><label>Фамилия</label><input type="text" name="last_name" id="edit_last_name"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone" id="edit_phone"></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Оправы -->
        <div id="addFrameModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addFrameModal').style.display='none'">&times;</span>
                <h2>➕ Добавить оправу</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_frame">
                    <div class="form-group"><label>Название модели <span class="required-mark">*</span></label><input type="text" name="model_name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" step="0.01"></div>
                    <div class="form-group"><label>Поставщик</label><select name="supplier_id"><option value="">Не выбран</option><?php foreach ($all_suppliers as $s) : ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['company_name']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editFrameModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editFrameModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать оправу</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_frame">
                    <input type="hidden" name="frame_id" id="edit_frame_id">
                    <div class="form-group"><label>Название модели <span class="required-mark">*</span></label><input type="text" name="model_name" id="edit_model_name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" id="edit_frame_price" step="0.01"></div>
                    <div class="form-group"><label>Поставщик</label><select name="supplier_id" id="edit_frame_supplier"><option value="">Не выбран</option><?php foreach ($all_suppliers as $s) : ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['company_name']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Линзы -->
        <div id="addLensModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addLensModal').style.display='none'">&times;</span>
                <h2>➕ Добавить линзы</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_lens">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" step="0.01"></div>
                    <div class="form-group"><label>Поставщик</label><select name="supplier_id"><option value="">Не выбран</option><?php foreach ($all_suppliers as $s) : ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['company_name']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editLensModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editLensModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать линзы</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_lens">
                    <input type="hidden" name="lens_id" id="edit_lens_id">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="name" id="edit_lens_name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" id="edit_lens_price" step="0.01"></div>
                    <div class="form-group"><label>Поставщик</label><select name="supplier_id" id="edit_lens_supplier"><option value="">Не выбран</option><?php foreach ($all_suppliers as $s) : ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['company_name']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Оптики -->
        <div id="addOpticianModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addOpticianModal').style.display='none'">&times;</span>
                <h2>➕ Добавить сотрудника</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_optician">
                    <div class="form-group"><label>Имя <span class="required-mark">*</span></label><input type="text" name="first_name" required></div>
                    <div class="form-group"><label>Фамилия</label><input type="text" name="last_name"></div>
                    <div class="form-group"><label>Квалификация</label><input type="text" name="qualification" placeholder="Врач, Оптик и т.д."></div>
                    <div class="form-group"><label>Зарплата</label><input type="number" name="salary" step="0.01"></div>
                    <div class="form-group"><label>Салон</label><select name="store_id"><option value="">Не выбран</option><?php foreach ($all_stores as $st) : ?><option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['address']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editOpticianModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editOpticianModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать сотрудника</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_optician">
                    <input type="hidden" name="optician_id" id="edit_optician_id">
                    <div class="form-group"><label>Имя <span class="required-mark">*</span></label><input type="text" name="first_name" id="edit_optician_first_name" required></div>
                    <div class="form-group"><label>Фамилия</label><input type="text" name="last_name" id="edit_optician_last_name"></div>
                    <div class="form-group"><label>Квалификация</label><input type="text" name="qualification" id="edit_optician_qualification"></div>
                    <div class="form-group"><label>Зарплата</label><input type="number" name="salary" id="edit_optician_salary" step="0.01"></div>
                    <div class="form-group"><label>Салон</label><select name="store_id" id="edit_optician_store"><option value="">Не выбран</option><?php foreach ($all_stores as $st) : ?><option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['address']) ?></option><?php endforeach; ?></select></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Салоны -->
        <div id="addStoreModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addStoreModal').style.display='none'">&times;</span>
                <h2>➕ Добавить салон</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_store">
                    <div class="form-group"><label>Адрес</label><input type="text" name="address"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone"></div>
                    <div class="form-group"><label>Часы работы</label><input type="text" name="working_hours" placeholder="9:00-20:00"></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editStoreModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editStoreModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать салон</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_store">
                    <input type="hidden" name="store_id" id="edit_store_id">
                    <div class="form-group"><label>Адрес</label><input type="text" name="address" id="edit_store_address"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone" id="edit_store_phone"></div>
                    <div class="form-group"><label>Часы работы</label><input type="text" name="working_hours" id="edit_store_hours"></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Поставщики -->
        <div id="addSupplierModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addSupplierModal').style.display='none'">&times;</span>
                <h2>➕ Добавить поставщика</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_supplier">
                    <div class="form-group"><label>Компания <span class="required-mark">*</span></label><input type="text" name="company_name" required></div>
                    <div class="form-group"><label>Город</label><input type="text" name="city"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone"></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editSupplierModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editSupplierModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать поставщика</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_supplier">
                    <input type="hidden" name="supplier_id" id="edit_supplier_id">
                    <div class="form-group"><label>Компания <span class="required-mark">*</span></label><input type="text" name="company_name" id="edit_supplier_company" required></div>
                    <div class="form-group"><label>Город</label><input type="text" name="city" id="edit_supplier_city"></div>
                    <div class="form-group"><label>Телефон</label><input type="text" name="phone" id="edit_supplier_phone"></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Типы продуктов -->
        <div id="addProductTypeModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addProductTypeModal').style.display='none'">&times;</span>
                <h2>➕ Добавить тип продукта</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_product_type">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="type_name" required></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editProductTypeModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editProductTypeModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать тип продукта</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_product_type">
                    <input type="hidden" name="product_type_id" id="edit_product_type_id">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="type_name" id="edit_product_type_name" required></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <!-- Прочие товары -->
        <div id="addOtherItemModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('addOtherItemModal').style.display='none'">&times;</span>
                <h2>➕ Добавить товар</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_other_item">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="item_name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" step="0.01"></div>
                    <button type="submit" class="btn">💾 Добавить</button>
                </form>
            </div>
        </div>
        
        <div id="editOtherItemModal" class="modal">
            <div class="modal-content">
                <span class="close-modal" onclick="document.getElementById('editOtherItemModal').style.display='none'">&times;</span>
                <h2>✏️ Редактировать товар</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit_other_item">
                    <input type="hidden" name="item_id" id="edit_other_item_id">
                    <div class="form-group"><label>Название <span class="required-mark">*</span></label><input type="text" name="item_name" id="edit_other_item_name" required></div>
                    <div class="form-group"><label>Цена</label><input type="number" name="price" id="edit_other_item_price" step="0.01"></div>
                    <button type="submit" class="btn">💾 Сохранить</button>
                </form>
            </div>
        </div>
        
        <div style="margin-top: 20px;">
            <a href="index.php" class="btn btn-warning">← На главную</a>
        </div>
    </div>
    
    <script>
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
	
	<script>
	// Функция для выбора/снятия всех чекбоксов
	function toggleAllCheckboxes(source, checkboxClass) {
		const checkboxes = document.querySelectorAll('.' + checkboxClass);
		checkboxes.forEach(checkbox => checkbox.checked = source.checked);
	}

	// Закрытие модальных окон при клике вне их
	window.onclick = function(event) {
		if (event.target.classList.contains('modal')) {
			event.target.style.display = 'none';
		}
	}
	</script>
	
</body>
</html>