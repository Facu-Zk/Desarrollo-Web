<?php

class ConfiguracionModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    private function verificarYCreaTabla() {
        $queryCrear = "
            CREATE TABLE IF NOT EXISTS `configuraciones` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `clave` varchar(50) NOT NULL,
                `valor` varchar(255) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ";
        $this->db->exec($queryCrear);

        $queryVerificar = "SELECT COUNT(*) FROM configuraciones WHERE clave = 'ingreso_abierto'";
        $stmtVerificar = $this->db->query($queryVerificar);
        if ($stmtVerificar && $stmtVerificar->fetchColumn() == 0) {
            $this->db->exec("INSERT INTO `configuraciones` (`clave`, `valor`) VALUES ('ingreso_abierto', '1')");
        }
    }

    public function obtenerValor(string $clave) {
        try {
            $query = "SELECT valor FROM configuraciones WHERE clave = :clave";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":clave", $clave, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            return $resultado ? $resultado['valor'] : null;
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || strpos($e->getMessage(), '42S02') !== false || strpos($e->getMessage(), 'not found') !== false) {
                $this->verificarYCreaTabla();
                // Reintentar la operación
                return $this->obtenerValor($clave);
            }
            throw $e;
        }
    }

    public function actualizarValor(string $clave, string $valor) {
        try {
            $query = "UPDATE configuraciones SET valor = :valor WHERE clave = :clave";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
            $stmt->bindParam(":clave", $clave, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || strpos($e->getMessage(), '42S02') !== false || strpos($e->getMessage(), 'not found') !== false) {
                $this->verificarYCreaTabla();
                // Reintentar la operación
                return $this->actualizarValor($clave, $valor);
            }
            throw $e;
        }
    }
}
?>
