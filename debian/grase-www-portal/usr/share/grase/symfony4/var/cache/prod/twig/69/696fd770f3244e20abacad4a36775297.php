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

/* @BazingaJsTranslation/config.js.twig */
class __TwigTemplate_5592748609e1fe5cbe0ae690c2fb4d33 extends \Twig\Template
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
        // line 1
        echo "(function (t) {
t.fallback = '";
        // line 2
        echo twig_escape_filter($this->env, ($context["fallback"] ?? null), "js", null, true);
        echo "';
t.defaultDomain = '";
        // line 3
        echo twig_escape_filter($this->env, ($context["defaultDomain"] ?? null), "js", null, true);
        echo "';
})(Translator);
";
    }

    public function getTemplateName()
    {
        return "@BazingaJsTranslation/config.js.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  44 => 3,  40 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@BazingaJsTranslation/config.js.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/vendor/willdurand/js-translation-bundle/Resources/views/config.js.twig");
    }
}
