<?php
use PHPUnit\Framework\TestCase;
use Application\Mail;

class MailTest extends TestCase {
    protected PDO $pdo;

    protected function setUp(): void
    {
        $dsn = "pgsql:host=" . getenv('DB_TEST_HOST') . ";dbname=" . getenv('DB_TEST_NAME');
        $this->pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'));
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Clean and reinitialize the table
        $this->pdo->exec("DROP TABLE IF EXISTS mail;");
        $this->pdo->exec("
            CREATE TABLE mail (
                id SERIAL PRIMARY KEY,
                subject TEXT NOT NULL,
                body TEXT NOT NULL
            );
        ");
    }

    public function testCreateMail() {
        $mail = new Mail($this->pdo);
        $id = $mail->createMail("Test Subject", "Test Body");
        $this->assertIsInt($id);
        $this->assertEquals(1, $id);
    }

    public function testGetMail() {
        $mail = new Mail($this->pdo);
        $id = $mail->createMail("Get Test", "Get Body");
        
        $result = $mail->getMail($id);
        $this->assertIsArray($result);
        $this->assertEquals("Get Test", $result['subject']);
        $this->assertEquals("Get Body", $result['body']);
    }

    public function testGetMailNotFound() {
        $mail = new Mail($this->pdo);
        $result = $mail->getMail(999);
        $this->assertFalse($result);
    }

    public function testGetAllMail() {
        $mail = new Mail($this->pdo);
        $mail->createMail("Subject 1", "Body 1");
        $mail->createMail("Subject 2", "Body 2");
        
        $results = $mail->getAllMail();
        $this->assertIsArray($results);
        $this->assertCount(2, $results);
    }

    public function testUpdateMail() {
        $mail = new Mail($this->pdo);
        $id = $mail->createMail("Original", "Original Body");
        
        $result = $mail->updateMail($id, "Updated", "Updated Body");
        $this->assertTrue($result);
        
        $updated = $mail->getMail($id);
        $this->assertEquals("Updated", $updated['subject']);
        $this->assertEquals("Updated Body", $updated['body']);
    }

    public function testUpdateMailNotFound() {
        $mail = new Mail($this->pdo);
        $result = $mail->updateMail(999, "Test", "Test");
        $this->assertFalse($result);
    }

    public function testDeleteMail() {
        $mail = New Mail($this->pdo);
        $id = $mail->createMail("To Delete", "Delete Me");
        
        $result = $mail->deleteMail($id);
        $this->assertTrue($result);
        
        $deleted = $mail->getMail($id);
        $this->assertFalse($deleted);
    }

    public function testDeleteMailNotFound() {
        $mail = new Mail($this->pdo);
        $result = $mail->deleteMail(999);
        $this->assertFalse($result);
    }
}
