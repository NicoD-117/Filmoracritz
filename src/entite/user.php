<?php
//test
namespace App\entite;

abstract class User
{
    protected ?int $id = null;
    protected string $pseudo;
    protected string $email;
    protected string $mdp;

    public function __construct(string $pseudo, string $email, string $mdp)
    {
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->mdp = $mdp;
    }

    // GETTEURS

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMdp(): string
    {
        return $this->mdp;
    }

    abstract public function getRole(): string;

    // SETTEURS

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function afficheUtilisateur(): void
    {
        echo "<table>";
        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->pseudo) . "</td>";
        echo "<td>" . htmlspecialchars($this->email) . "</td>";
        echo "<td>" . htmlspecialchars($this->getRole()) . "</td>";
        echo "</tr>";
        echo "</table>";
    }
}

function loginUser(\PDO $pdo, string $email, string $password): bool
{
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $query->bindValue("email", $email);
    $query->execute();

    $user = $query->fetch(\PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["pseudo"] = $user["pseudo"];
    $_SESSION["role"] = $user["role"];

        return true;
    }

    return false;
}

function requireRole(array $rolesAutorises): void
{
    if (!isset($_SESSION["role"])) {
        header("Location: login.php");
        exit;
    }

    if (!in_array($_SESSION["role"], $rolesAutorises, true)) {
        http_response_code(403);
        exit("Accès Interdit");
    }
}
