<?php
/**
 * FILE: models/EmployeeModel.php
 * FUNGSI: Berisi semua operasi database untuk tabel employees
 */

class EmployeeModel {
    private $conn;
    private $table_name = "employees";

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // METHOD 1: Read semua employees
    public function getAllEmployees() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 2: Create employee baru
    public function createEmployee($data) {
        $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, email, department, position, salary, hire_date) VALUES (:first_name, :last_name, :email, :department, :position, :salary, :hire_date)";

        $stmt = $this->conn->prepare($query);

        // Bind parameters untuk keamanan (mencegah SQL injection)
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);

        return $stmt->execute();
    }

    // METHOD 3: Update employee
    public function updateEmployee($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET first_name = :first_name, last_name = :last_name, email = :email, department = :department, position = :position, salary = :salary, hire_date = :hire_date WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);

        return $stmt->execute();
    }

    // METHOD 4: Delete employee
    public function deleteEmployee($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // METHOD 5: Get single employee by ID
    public function getEmployeeById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 6: Get data dari VIEW employee_summary
    public function getEmployeeSummary() {
        $query = "SELECT * FROM employee_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 7: Get data dari VIEW department_stats
    public function getDepartmentStats() {
        $query = "SELECT * FROM department_stats";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 8: Get data dari MATERIALIZED VIEW dashboard_summary
    public function getDashboardSummary() {
        $query = "SELECT * FROM dashboard_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 9: Refresh materialized view
    public function refreshDashboard() {
        $query = "REFRESH MATERIALIZED VIEW dashboard_summary";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute();
    }

    // METHOD 10: Statistik gaji per departemen (AVG, MAX, MIN, COUNT)
    public function getSalaryStatsByDepartment() {
        $query = "SELECT department,
                         ROUND(AVG(salary)) AS avg_salary,
                         MAX(salary)        AS max_salary,
                         MIN(salary)        AS min_salary,
                         COUNT(*)           AS total_employees
                  FROM " . $this->table_name . "
                  GROUP BY department
                  ORDER BY department";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 11: Ringkasan agregat keseluruhan (AVG, MAX, MIN, COUNT)
    public function getOverallSalarySummary() {
        $query = "SELECT ROUND(AVG(salary)) AS avg_salary_all,
                         MAX(salary)        AS max_salary_all,
                         MIN(salary)        AS min_salary_all,
                         COUNT(*)           AS total_employees
                  FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 12: Statistik masa kerja (Junior, Middle, Senior) menggunakan CASE WHEN, COUNT(), GROUP BY
    public function getTenureStats() {
        $query = "SELECT t.tenure_level, t.total_employees
                  FROM (
                      SELECT
                          CASE
                              WHEN age(CURRENT_DATE, hire_date) < interval '1 year' THEN 'Junior'
                              WHEN age(CURRENT_DATE, hire_date) <= interval '3 years' THEN 'Middle'
                              ELSE 'Senior'
                          END AS tenure_level,
                          COUNT(*) AS total_employees
                      FROM " . $this->table_name . "
                      GROUP BY 1
                  ) AS t
                  ORDER BY CASE t.tenure_level WHEN 'Junior' THEN 1 WHEN 'Middle' THEN 2 ELSE 3 END";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 13: Overview karyawan - total karyawan, total gaji per bulan, rata-rata masa kerja (tahun)
    public function getEmployeeOverview() {
        $query = "SELECT 
                     COUNT(*)                                     AS total_employees,
                     SUM(salary)                  AS total_salary,
                     COALESCE(ROUND(AVG(EXTRACT(EPOCH FROM age(CURRENT_DATE, hire_date))) / 31557600.0, 1), 0) AS avg_tenure_years
                  FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
