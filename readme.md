
create a database and put that name in $database variable

create a database table for inquiries

CREATE TABLE inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100),
  email VARCHAR(100),
  company_name VARCHAR(100),
  num_employees VARCHAR(20),
  message TEXT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
