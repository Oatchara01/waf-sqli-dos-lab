waf-sqli-dos-lab

โครงการทดสอบ WAF (nginx + ModSecurity + OWASP CRS) เพื่อฝึกการตรวจจับ SQL Injection (รวมการพยายาม bypass ด้วย HEX / UNHEX / CHAR) และ DoS emulation (ด้วย wrk) — เก็บผลลัพธ์และ log สำหรับเขียนรายงาน

วัตถุประสงค์: ทดสอบการป้องกัน SQLi และผลต่อระบบเมื่อถูกโจมตีแบบ volume (DoS-emulation)

สถาปัตยกรรม: WAF (nginx+ModSecurity+CRS) → web-backend (PHP/Apache) → movie-db (MySQL)

ผลลัพธ์ที่ต้องส่ง: log จาก WAF (access.log, error.log, audit.log), log ของ sqlmap และ wrk, รายงาน PDF
