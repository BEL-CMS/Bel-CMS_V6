<?php
/**
 * Bel-CMS [Content management system]
 * @version 6.0.0 [PHP8.5]
 * @link https://bel-cms.dev
 * @license MIT license
 * @author as Stive - stive@determe.be
*/
#######################################################
declare(strict_types=1);                              #
#######################################################

namespace BelCMS\ThemeManager\Core;

use BelCMS\Core\BDD;
use BelCMS\Core\PDOConnection;
use RuntimeException;
use Throwable;

/** Repository using the BDD fluent API supplied for Bel-CMS 6.0.0. */
final class ThemeRepository
{
    private const THEMES = 'belcms_themes';
    private const VARIABLES = 'belcms_theme_variables';
    private const RULES = 'belcms_theme_rules';

    public function getThemes(): array
    {
        return (new BDD())->table(self::THEMES)->isObject(false)->orderby('DESC')->queryAll();
    }

    public function getTheme(int $id): ?array
    {
        if ($id < 1) return null;
        $row = (new BDD())->table(self::THEMES)->isObject(false)->where(['name' => 'id', 'value' => $id])->queryOne();
        return is_array($row) ? $row : null;
    }

    public function getActiveTheme(): ?array
    {
        $row = (new BDD())->table(self::THEMES)->isObject(false)->where(['name' => 'is_active', 'value' => 1])->queryOne();
        return is_array($row) ? $row : null;
    }

    public function createTheme(string $name, string $slug, ?string $description = null): int
    {
        if (trim($name) === '' || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            throw new \InvalidArgumentException('Nom ou identifiant de thème invalide.');
        }
        $bdd = new BDD();
        if (!$bdd->table(self::THEMES)->insert(['name' => $name, 'slug' => $slug, 'description' => $description, 'is_active' => 0])) {
            throw new RuntimeException('La création du thème a échoué.');
        }
        return (int) $bdd->lastId();
    }

    public function getVariables(int $themeId): array
    {
        $rows = (new BDD())->table(self::VARIABLES)->isObject(false)->where(['name' => 'theme_id', 'value' => $themeId])->queryAll();
        $result = [];
        foreach ($rows as $row) $result[$row['variable_name']] = $row['variable_value'];
        return $result;
    }

    public function getRules(int $themeId): array
    {
        $rows = (new BDD())->table(self::RULES)->isObject(false)->where(['name' => 'theme_id', 'value' => $themeId])->queryAll();
        $result = [];
        foreach ($rows as $row) $result[$row['component']][$row['property']] = $row['value'];
        return $result;
    }

    public function saveVariable(int $themeId, string $name, string $value): void
    {
        $this->assertTheme($themeId);
        $this->upsert(self::VARIABLES, ['theme_id' => $themeId, 'variable_name' => $name], ['variable_value' => $value]);
    }

    public function saveRule(int $themeId, string $component, string $property, string $value): void
    {
        $this->assertTheme($themeId);
        $this->upsert(self::RULES, ['theme_id' => $themeId, 'component' => $component, 'property' => $property], ['value' => $value]);
    }

    /**
     * Duplicate a theme and all its variables and component rules.
     * The source remains unchanged and the duplicate is always inactive.
     */
    public function duplicateTheme(
        int $sourceId,
        string $newName,
        string $newSlug,
        ?string $newDescription = null
    ): int {
        $newName = trim($newName);
        $newSlug = trim($newSlug);

        if ($sourceId < 1 || $newName === '' ||
            !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $newSlug)) {
            throw new \InvalidArgumentException('Informations du thème dupliqué invalides.');
        }

        $pdo = PDOConnection::getInstance()->getConnection();

        try {
            $pdo->beginTransaction();

            $source = $pdo->prepare(
                'SELECT id FROM ' . self::THEMES . ' WHERE id = :id FOR UPDATE'
            );
            $source->execute([':id' => $sourceId]);

            if ($source->fetchColumn() === false) {
                throw new RuntimeException('Thème source introuvable.');
            }

            $insert = $pdo->prepare(
                'INSERT INTO ' . self::THEMES .
                ' (name, slug, description, is_active) VALUES (:name, :slug, :description, 0)'
            );
            $insert->execute([
                ':name' => $newName,
                ':slug' => $newSlug,
                ':description' => $newDescription,
            ]);

            $newId = (int) $pdo->lastInsertId();

            $copyVariables = $pdo->prepare(
                'INSERT INTO ' . self::VARIABLES .
                ' (theme_id, variable_name, variable_value)
                 SELECT :new_theme_id, variable_name, variable_value
                 FROM ' . self::VARIABLES . ' WHERE theme_id = :source_theme_id'
            );
            $copyVariables->execute([
                ':new_theme_id' => $newId,
                ':source_theme_id' => $sourceId,
            ]);

            $copyRules = $pdo->prepare(
                'INSERT INTO ' . self::RULES .
                ' (theme_id, component, property, value)
                 SELECT :new_theme_id, component, property, value
                 FROM ' . self::RULES . ' WHERE theme_id = :source_theme_id'
            );
            $copyRules->execute([
                ':new_theme_id' => $newId,
                ':source_theme_id' => $sourceId,
            ]);

            $pdo->commit();

            return $newId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Delete an inactive theme.
     * Related variables and rules are removed by the SQL foreign keys.
     */
    public function deleteTheme(int $themeId): void
    {
        if ($themeId < 1) {
            throw new RuntimeException('Identifiant de thème invalide.');
        }

        $pdo = PDOConnection::getInstance()->getConnection();

        try {
            $pdo->beginTransaction();

            $theme = $pdo->prepare(
                'SELECT id, is_active FROM ' . self::THEMES . ' WHERE id = :id FOR UPDATE'
            );
            $theme->execute([':id' => $themeId]);
            $row = $theme->fetch(\PDO::FETCH_ASSOC);

            if ($row === false) {
                throw new RuntimeException('Thème introuvable.');
            }

            if ((int) $row['is_active'] === 1) {
                throw new RuntimeException(
                    'Impossible de supprimer le thème actif. Activez un autre thème avant sa suppression.'
                );
            }

            $delete = $pdo->prepare(
                'DELETE FROM ' . self::THEMES . ' WHERE id = :id AND is_active = 0'
            );
            $delete->execute([':id' => $themeId]);

            if ($delete->rowCount() !== 1) {
                throw new RuntimeException('La suppression du thème a échoué.');
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Activate a theme atomically.
     *
     * A common row lock serializes concurrent activation requests.
     * The unique generated active_slot column in install.sql is the
     * database-level guarantee that at most one theme can be active.
     */
    public function activateTheme(int $themeId): void
    {
        if ($themeId < 1) {
            throw new RuntimeException('Identifiant de thème invalide.');
        }

        $pdo = PDOConnection::getInstance()->getConnection();

        try {
            $pdo->beginTransaction();

            // Lock the first theme row as a mutex shared by every activation.
            $mutex = $pdo->query(
                'SELECT id FROM ' . self::THEMES . ' ORDER BY id ASC LIMIT 1 FOR UPDATE'
            )->fetchColumn();

            if ($mutex === false) {
                throw new RuntimeException('Aucun thème disponible.');
            }

            // Check and lock the requested theme after acquiring the mutex.
            $check = $pdo->prepare(
                'SELECT id FROM ' . self::THEMES . ' WHERE id = :id FOR UPDATE'
            );
            $check->execute([':id' => $themeId]);

            if ($check->fetchColumn() === false) {
                throw new RuntimeException('Thème introuvable.');
            }

            $pdo->exec(
                'UPDATE ' . self::THEMES . ' SET is_active = 0 WHERE is_active = 1'
            );

            $activate = $pdo->prepare(
                'UPDATE ' . self::THEMES . ' SET is_active = 1 WHERE id = :id'
            );
            $activate->execute([':id' => $themeId]);

            if ($activate->rowCount() < 1) {
                // MySQL may report 0 when the requested theme was already active.
                $verify = $pdo->prepare(
                    'SELECT is_active FROM ' . self::THEMES . ' WHERE id = :id'
                );
                $verify->execute([':id' => $themeId]);

                if ((int) $verify->fetchColumn() !== 1) {
                    throw new RuntimeException('Impossible d’activer le thème demandé.');
                }
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    private function assertTheme(int $themeId): void
    {
        if ($themeId < 1 || $this->getTheme($themeId) === null) throw new RuntimeException('Thème introuvable.');
    }

    private function upsert(string $table, array $identity, array $values): void
    {
        $conditions = [];
        foreach ($identity as $column => $value) $conditions[] = ['name' => $column, 'value' => $value];
        $existing = (new BDD())->table($table)->isObject(false)->where($conditions)->queryOne();
        if (is_array($existing)) {
            $ok = (new BDD())->table($table)->where(['name' => 'id', 'value' => (int) $existing['id']])->update($values);
        } else {
            $ok = (new BDD())->table($table)->insert($identity + $values);
        }
        if (!$ok) throw new RuntimeException('Impossible d’enregistrer les paramètres du thème.');
    }
}
