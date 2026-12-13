
<?php

use PHPUnit\Framework\TestCase;

class ProjectStructureTest extends TestCase
{
    private string $projectRoot;

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__);
    }

    public function testApplicationEntryPointExists(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/index.php'
        );
    }

    public function testDatabaseConfigurationExists(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/app/config/database.php'
        );
    }

    public function testDatabaseSchemaExists(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/database/schema.sql'
        );

        $this->assertNotEmpty(
            file_get_contents(
                $this->projectRoot . '/database/schema.sql'
            )
        );
    }

    public function testAuthenticationFilesExist(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/app/auth/login.php'
        );

        $this->assertFileExists(
            $this->projectRoot . '/app/auth/register.php'
        );
    }

    public function testTicketManagementFilesExist(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/app/employee/create_ticket.php'
        );

        $this->assertFileExists(
            $this->projectRoot . '/app/admin/manage_tickets.php'
        );
    }

    public function testUserDashboardsExist(): void
    {
        $this->assertFileExists(
            $this->projectRoot . '/app/admin/dashboard.php'
        );

        $this->assertFileExists(
            $this->projectRoot . '/app/employee/dashboard.php'
        );

        $this->assertFileExists(
            $this->projectRoot . '/app/technician/dashboard.php'
        );
    }
}
