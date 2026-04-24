<?php

namespace RSport;


defined('ABSPATH') || exit;

class SPORT{
    protected array $controllers = [];
    protected array $hooks = [];


    public function __construct()
    {
        $this->loadHelpers();
        $this->loadRoutes();
    }

    /**
     * Load helpers file để sử dụng trên toàn bộ plugin.
     */
    
    protected function loadHelpers(): void
    {
        $helpersPath = trailingslashit(AI_CHATBOX_VGTECH_DIR) . 'service/Helpers.php';

        if (is_readable($helpersPath)) {
            require_once $helpersPath;
        } else {
            error_log(sprintf('WP Realtime Sport Plugin: Helpers file not found or unreadable at %s', $helpersPath));
        }
    }


    protected function loadRoutes(): void
    {
        $routePath = trailingslashit(AI_CHATBOX_VGTECH_DIR) . 'route.php';
        if (file_exists($routePath)) {
            $routes = require $routePath;
            $this->controllers = $routes['controllers'] ?? [];
            $this->hooks = $routes['hooks'] ?? [];
        } else {
            error_log("WP Realtime Sport Plugin: route.php not found at $routePath");
        }
    }


    public function register(): void
    {
        foreach ($this->hooks as $hook) {
            [$type, $hookName, $callback] = $hook;

            // Xử lý callback nếu là class method
            if (is_array($callback)) {
                $classOrInstance = $callback[0];
                $method = $callback[1];

                if (class_exists($classOrInstance)) {
                    $ref = new \ReflectionMethod($classOrInstance, $method);
                    if (!$ref->isStatic()) {
                        $instance = new $classOrInstance();
                        $callback = [$instance, $method];
                    }
                } else {
                    error_log("WP Realtime Sport Plugin: Controller class {$classOrInstance} not found. Hook {$hookName} not registered.");
                    continue;
                }
            } elseif (is_string($callback) && !function_exists($callback)) {
                error_log("WP Realtime Sport Plugin: Callback function {$callback} not found for hook {$hookName}.");
                continue;
            }

            // Xử lý các loại hook
            switch ($type) {
                case 'action':
                    $priority = $hook[3] ?? 10;
                    $accepted_args = $hook[4] ?? 1;
                    add_action($hookName, $callback, $priority, $accepted_args);
                    break;
                case 'filter':
                    $priority = $hook[3] ?? 10;
                    $accepted_args = $hook[4] ?? 1;
                    add_filter($hookName, $callback, $priority, $accepted_args);
                    break;
                case 'shortcode':
                    add_shortcode($hookName, $callback);
                    break;
                default:
                    error_log("WP Realtime Sport Plugin: Unknown hook type {$type} for hook {$hookName}.");
                    break;
            }
        }
    }


    public function run(): void {
        foreach ($this->controllers as $controllerClass) {
            if (!class_exists($controllerClass)) {
                error_log("WP Realtime Sport Plugin: Controller not found - {$controllerClass}");
                continue;
            }
            
            new $controllerClass();
        }
    }
}