<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* @Maker/controller/Controller.tpl.php */
class __TwigTemplate_45a06a28b954a0ccdd1f0ac9ab382398 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/controller/Controller.tpl.php"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/controller/Controller.tpl.php"));

        // line 1
        echo "<?= \"<?php\\n\" ?>

namespace <?= \$class_data->getNamespace(); ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
<?= \$generator->generateRouteForControllerMethod(\$route_path, \$route_name); ?>
    public function <?= \$method_name ?>(): <?php if (\$with_template) { ?>Response<?php } else { ?>JsonResponse<?php } ?>

    {
<?php if (\$with_template) { ?>
        return \$this->render('<?= \$template_name ?>', [
            'controller_name' => '<?= \$class_data->getClassName() ?>',
        ]);
<?php } else { ?>
        return \$this->json([
            'message' => 'Welcome to your new controller!',
            'path' => '<?= \$relative_path; ?>',
        ]);
<?php } ?>
    }
}
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    public function getTemplateName()
    {
        return "@Maker/controller/Controller.tpl.php";
    }

    public function getDebugInfo()
    {
        return array (  43 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<?= \"<?php\\n\" ?>

namespace <?= \$class_data->getNamespace(); ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
<?= \$generator->generateRouteForControllerMethod(\$route_path, \$route_name); ?>
    public function <?= \$method_name ?>(): <?php if (\$with_template) { ?>Response<?php } else { ?>JsonResponse<?php } ?>

    {
<?php if (\$with_template) { ?>
        return \$this->render('<?= \$template_name ?>', [
            'controller_name' => '<?= \$class_data->getClassName() ?>',
        ]);
<?php } else { ?>
        return \$this->json([
            'message' => 'Welcome to your new controller!',
            'path' => '<?= \$relative_path; ?>',
        ]);
<?php } ?>
    }
}
", "@Maker/controller/Controller.tpl.php", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/vendor/symfony/maker-bundle/templates/controller/Controller.tpl.php");
    }
}
