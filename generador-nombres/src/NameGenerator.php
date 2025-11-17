<?php
/**
 * Clase NameGenerator - Lógica central del generador de nombres
 */
class NameGenerator {
    private $db;
    private $config;
    
    // Lista de nombres auténticos del Ecuador
    private $names = [
        'A' => ['Ana','Andrés','Alejandro','Alejandra','Adrián','Adriana','Alberto','Alicia','Arturo','Amanda','Ángel','Aurora'],
        'B' => ['Brenda','Benjamín','Blanca','Berenice','Bryan','Belén','Bernardo','Bruno','Bárbara','Beatriz','Betsabé'],
        'C' => ['Carlos','Camila','Carolina','Cristian','Cristina','César','Cecilia','Claudia','Claudio','Catalina','Cinthia','Cipriano'],
        'D' => ['Diego','Daniel','Daniela','Diana','David','Dante','Dolores','Darío','Deissy','Denisse','Delia','Dionicio'],
        'E' => ['Eduardo','Esteban','Ernesto','Elena','Elisa','Emilia','Enrique','Édgar','Eva','Estefanía','Eliana','Ernestina'],
        'F' => ['Francisco','Fernando','Felipe','Fabián','Fernanda','Félix','Florencia','Freddy','Flor','Frida','Fátima','Fortunato'],
        'G' => ['Gabriel','Gabriela','Gustavo','Galo','Gloria','Graciela','Gonzalo','Gisela','Genoveva','Gregorio','Griselda','Grisela'],
        'H' => ['Héctor','Hugo','Henry','Hernán','Helena','Herminia','Hilario','Haydee','Héctor','Hilda','Hilma','Homero'],
        'I' => ['Iván','Isabel','Isabela','Inés','Irene','Ivy','Ignacio','Íris','Irma','Ismael','Ifigenia','Ildefonso'],
        'J' => ['José','Juan','Javier','Jorge','Juliana','Jaime','Jimena','Johana','Jacqueline','Jeanette','Joaquín','Juldalia'],
        'K' => ['Kevin','Katia','Karen','Karina','Katiuska','Kiara','Klaus','Karol','Kendrick','Katrina','Kassandra','Khalid'],
        'L' => ['Luis','Laura','Luisa','Leonardo','Lorena','Luz','Lucía','Lucas','Laureano','Leopoldo','Leonor','Liliana'],
        'M' => ['María','Miguel','Marco','Marcos','Matías','Mariana','Monica','Mauricio','Martha','Melissa','Manuel','Magdalena'],
        'N' => ['Nicolás','Natalia','Nelson','Norberto','Nora','Néstor','Narciso','Natividad','Nidia','Nely','Norvín','Nazario'],
        'O' => ['Óscar','Omar','Olga','Octavio','Oriana','Oliver','Onofre','Ofelia','Odette','Obdulio','Olegario','Othoniel'],
        'P' => ['Pablo','Paola','Patricia','Pedro','Pilar','Priscila','Pamela','Patricio','Pabla','Paulina','Perpetua','Prudencio'],
        'Q' => ['Quintín','Quirino','Quiana','Quincy','Quintiliano','Querubín','Quiliano','Quintiliana','Querida','Quiteria','Queli','Quique'],
        'R' => ['Ricardo','Rosa','Raúl','Roberto','Renato','Raquel','Rafael','Rubén','Rosita','Rosario','Remedios','Roque'],
        'S' => ['Santiago','Sebastián','Sofía','Sandra','Samuel','Susana','Sergio','Soledad','Salvadora','Salomón','Sabrina','Silvestre'],
        'T' => ['Tomás','Tatiana','Teresa','Tania','Teodoro','Trinidad','Teodomiro','Teófila','Timoteo','Toribio','Telesforo','Terrencia'],
        'U' => ['Ulises','Urbano','Úrsula','Ubaldo','Ulices','Urbano','Úrsula','Ulpiano','Ursulina','Ursulo','Urrutia','Uranio'],
        'V' => ['Víctor','Valentina','Valeria','Vanessa','Vicente','Verónica','Viviana','Venancio','Valeriana','Valente','Violeta','Valentín'],
        'W' => ['Walter','William','Wendy','Wilson','Wilfreda','Waldina','Waldemar','Walfried','Willian','Winona','Wanda','Walfrido'],
        'X' => ['Ximena','Xavier','Xiomara','Xochiquetzal','Xenia','Xochitl','Xandrés','Xandra','Xandro','Xochiquetzal','Xila','Xiomara'],
        'Y' => ['Yuliana','Yamila','Yadira','Yessica','Yahir','Yovani','Yolanda','Yanira','Yasmín','Yajaira','Yemaya','Yenny'],
        'Z' => ['Zulema','Zuleika','Zoé','Zulay','Zenaida','Zita','Zacarías','Zacarias','Zenobia','Zósimo','Zósima','Zaida'],
    ];

    public function __construct() {
        $this->db = Database::getInstance();
        $this->config = Config::get('generator');
    }

    public function generate($letter, $save = true, $gender = 'any') {
        // Validar entrada
        $letter = strtoupper(trim($letter));
        
        if (strlen($letter) !== 1 || !preg_match('/^[A-Z]$/', $letter)) {
            throw new Exception('Por favor, proporciona una letra válida (A-Z).');
        }

        if (!isset($this->names[$letter]) || empty($this->names[$letter])) {
            throw new Exception("No se encontraron nombres que comienzan con la letra '{$letter}'.");
        }

        // Obtener nombres disponibles
        $availableNames = $this->names[$letter];

        // Filtrar por género si se solicita: 'male', 'female' o 'any'
        $gender = strtolower(trim($gender));
        if (!in_array($gender, ['male', 'female', 'any'])) {
            $gender = 'any';
        }

        if ($gender !== 'any') {
            $availableNames = array_values(array_filter($availableNames, function($n) use ($gender) {
                if ($gender === 'female') {
                    return $this->isFemaleName($n);
                }
                // male
                return !$this->isFemaleName($n);
            }));
        }

        // Si no hay nombres tras el filtrado, informar al usuario
        if (count($availableNames) === 0) {
            $gLabel = $gender === 'any' ? 'cualquier género' : ($gender === 'female' ? 'mujer' : 'hombre');
            throw new Exception("No se encontraron nombres para la letra '{$letter}' y el género '{$gLabel}'.");
        }

        $maxNames = min($this->config['max_names_per_request'], count($availableNames));

        // Seleccionar nombres aleatorios sin repetición: mezclar y tomar primeros $maxNames
        shuffle($availableNames);
        $selectedNames = array_slice($availableNames, 0, $maxNames);

        $results = [];
        foreach ($selectedNames as $name) {
            
            // Guardar en BD si se solicita
            if ($save) {
                try {
                    $this->saveName($name);
                    $results[] = ['name' => $name, 'saved' => true];
                } catch (Exception $e) {
                    $results[] = ['name' => $name, 'saved' => false, 'error' => $e->getMessage()];
                }
            } else {
                $results[] = ['name' => $name, 'saved' => false];
            }
        }

        // Ordenar alfabéticamente
        usort($results, function($a, $b) {
            return strcasecmp($a['name'], $b['name']);
        });

        return $results;
    }

    /**
     * Heurística simple para determinar si un nombre es femenino.
     * Actualmente considera femenino si termina en 'a' (ej: "María")
     * o si está en una lista de excepciones femeninas. Esto no es perfecto
     * pero funciona como filtro práctico para esta herramienta.
     */
    private function isFemaleName($name) {
        $nameLower = mb_strtolower(trim($name), 'UTF-8');

        // Nombres que deben considerarse femeninos aunque no terminen en 'a'
        static $femaleExceptions = [
            'isabel', 'isabela', 'evelyn', 'eden', 'noemi', 'yolanda', 'janet', 'wendy', 'jeanette', 'jacqueline'
        ];

        $lastChar = mb_substr($nameLower, -1, 1, 'UTF-8');
        if ($lastChar === 'a') {
            return true;
        }

        if (in_array($nameLower, $femaleExceptions, true)) {
            return true;
        }

        return false;
    }

    private function saveName($name) {
        $sql = "INSERT INTO `generated_names` (`name`) VALUES (:name)";
        try {
            $id = $this->db->insert($sql, [':name' => $name]);
            // Log success for debugging
            $logDir = __DIR__ . '/../logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            @file_put_contents($logDir . '/save.log', date('Y-m-d H:i:s') . " - Saved: {$name} (id={$id})\n", FILE_APPEND | LOCK_EX);
            return $id;
        } catch (Exception $e) {
            // Log error for debugging
            $logDir = __DIR__ . '/../logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            @file_put_contents($logDir . '/save.log', date('Y-m-d H:i:s') . " - Error saving: {$name} - " . $e->getMessage() . "\n", FILE_APPEND | LOCK_EX);
            throw $e;
        }
    }

    public function getHistory($limit = 50) {
        $sql = "SELECT `id`, `name`, `created_at` FROM `generated_names` ORDER BY `created_at` DESC LIMIT :limit";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
