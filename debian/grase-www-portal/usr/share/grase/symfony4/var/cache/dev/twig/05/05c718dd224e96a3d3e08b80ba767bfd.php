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

/* @Maker/scheduler/Schedule.tpl.php */
class __TwigTemplate_7d66928f2145d9c4e477ce3bb674bddb extends \Twig\Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/scheduler/Schedule.tpl.php"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/scheduler/Schedule.tpl.php"));

        // line 1
        echo "<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

#[AsSchedule<?php if (\$has_transport_name): ?>('<?= \$transport_name; ?>')<?php endif ?>]
final class <?= \$class_name; ?> implements ScheduleProviderInterface
{
    public function __construct(
        private CacheInterface \$cache,
    ) {
    }

    public function getSchedule(): Schedule
    {
        return (new Schedule())
            ->add(
<?php if (\$has_custom_message): ?>
            // @TODO - Modify the frequency to suite your needs
            RecurringMessage::every('1 hour', new <?= \$message_class_name; ?>()),
<?php else: ?>
            // @TODO - Create a Message to schedule
            // RecurringMessage::every('1 hour', new App\\Message\\Message()),
<?php endif ?>
            )
            ->stateful(\$this->cache)
        ;
    }
}
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    public function getTemplateName()
    {
        return "@Maker/scheduler/Schedule.tpl.php";
    }

    public function getDebugInfo()
    {
        return array (  43 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

#[AsSchedule<?php if (\$has_transport_name): ?>('<?= \$transport_name; ?>')<?php endif ?>]
final class <?= \$class_name; ?> implements ScheduleProviderInterface
{
    public function __construct(
        private CacheInterface \$cache,
    ) {
    }

    public function getSchedule(): Schedule
    {
        return (new Schedule())
            ->add(
<?php if (\$has_custom_message): ?>
            // @TODO - Modify the frequency to suite your needs
            RecurringMessage::every('1 hour', new <?= \$message_class_name; ?>()),
<?php else: ?>
            // @TODO - Create a Message to schedule
            // RecurringMessage::every('1 hour', new App\\Message\\Message()),
<?php endif ?>
            )
            ->stateful(\$this->cache)
        ;
    }
}
", "@Maker/scheduler/Schedule.tpl.php", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/vendor/symfony/maker-bundle/templates/scheduler/Schedule.tpl.php");
    }
}
