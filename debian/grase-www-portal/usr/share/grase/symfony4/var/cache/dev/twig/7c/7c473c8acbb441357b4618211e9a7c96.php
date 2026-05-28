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

/* @Maker/test/Functional.tpl.php */
class __TwigTemplate_15eb5bb94a94b5acba17b7f3e73f7770 extends \Twig\Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/test/Functional.tpl.php"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/test/Functional.tpl.php"));

        // line 1
        echo "<?php /* @deprecated remove this method when removing make:unit-test and make:functional-test */ ?>
<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends <?= \$panther_is_available ? 'PantherTestCase' : 'WebTestCase' ?><?= \"\\n\" ?>
{
    public function testSomething(): void
    {
<?php if (\$panther_is_available): ?>
        \$client = static::createPantherClient();
<?php else: ?>
        \$client = static::createClient();
<?php endif ?>
        \$crawler = \$client->request('GET', '/');

<?php if (\$web_assertions_are_available): ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertResponseIsSuccessful();
<?php endif ?>
        \$this->assertSelectorTextContains('h1', 'Hello World');
<?php else: ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertSame(200, \$client->getResponse()->getStatusCode());
<?php endif ?>
        \$this->assertStringContainsString('Hello World', \$crawler->filter('h1')->text());
<?php endif ?>
    }
}
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    public function getTemplateName()
    {
        return "@Maker/test/Functional.tpl.php";
    }

    public function getDebugInfo()
    {
        return array (  43 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<?php /* @deprecated remove this method when removing make:unit-test and make:functional-test */ ?>
<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends <?= \$panther_is_available ? 'PantherTestCase' : 'WebTestCase' ?><?= \"\\n\" ?>
{
    public function testSomething(): void
    {
<?php if (\$panther_is_available): ?>
        \$client = static::createPantherClient();
<?php else: ?>
        \$client = static::createClient();
<?php endif ?>
        \$crawler = \$client->request('GET', '/');

<?php if (\$web_assertions_are_available): ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertResponseIsSuccessful();
<?php endif ?>
        \$this->assertSelectorTextContains('h1', 'Hello World');
<?php else: ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertSame(200, \$client->getResponse()->getStatusCode());
<?php endif ?>
        \$this->assertStringContainsString('Hello World', \$crawler->filter('h1')->text());
<?php endif ?>
    }
}
", "@Maker/test/Functional.tpl.php", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/vendor/symfony/maker-bundle/templates/test/Functional.tpl.php");
    }
}
