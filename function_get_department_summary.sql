CREATE OR REPLACE FUNCTION get_department_summary()
RETURNS TABLE (
    department      text,
    employee_count  integer,
    avg_salary      numeric(18,2),
    total_budget    numeric(18,2)
)
LANGUAGE sql
STABLE
AS $$
    SELECT
        e.department,
        COUNT(*)::int                            AS employee_count,
        AVG(e.salary)::numeric(18,2)             AS avg_salary,
        SUM(e.salary)::numeric(18,2)             AS total_budget
    FROM employees e
    GROUP BY e.department
    ORDER BY e.department;
$$;
