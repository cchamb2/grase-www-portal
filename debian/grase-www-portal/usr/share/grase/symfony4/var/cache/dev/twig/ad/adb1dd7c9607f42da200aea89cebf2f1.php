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

/* login.html.twig */
class __TwigTemplate_55cb4055196f90b68bbd60eba58c49e3 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'navbar' => [$this, 'block_navbar'],
            'bodyclass' => [$this, 'block_bodyclass'],
            'body' => [$this, 'block_body'],
            'footer' => [$this, 'block_footer'],
            'stylesheets' => [$this, 'block_stylesheets'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "login.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "login.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
    public function block_navbar($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "navbar"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "navbar"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 6
    public function block_bodyclass($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "bodyclass"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "bodyclass"));

        echo "hold-transition login-page";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 9
        echo "    <div class=\"login-box\">
        <div class=\"login-logo\">
            <img src=\"";
        // line 11
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/grase_512.png"), "html", null, true);
        echo "\" height=\"100px\"/><br/><a href=\"\"><b>Grase</b>Hotspot</a>
        </div><!-- /.login-logo -->

        ";
        // line 14
        if ((isset($context["firstRunWizardNeeded"]) || array_key_exists("firstRunWizardNeeded", $context) ? $context["firstRunWizardNeeded"] : (function () { throw new RuntimeError('Variable "firstRunWizardNeeded" does not exist.', 14, $this->source); })())) {
            // line 15
            echo "            <!-- First run wizard warning -->
            <div class=\"card card-danger width\">
                <div class=\"card-header\">
                    <h5><i class=\"material-icons\">warning</i>";
            // line 18
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("login.first-run-wizard.warning.title", [], "messages");
            echo "</h5>
                </div>
                <div class=\"card-body\">
                    ";
            // line 21
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("login.first-run-wizard.warning.body", [], "messages");
            // line 22
            echo "                </div>
            </div>
        ";
        }
        // line 25
        echo "
        <div class=\"card\">
            <div class=\"login-box-body card-body\">
                <p class=\"login-box-msg\">Sign in to access the Admin area</p>
                ";
        // line 29
        if ((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 29, $this->source); })())) {
            // line 30
            echo "                    <div class=\"alert alert-danger show\" role=\"alert\">
                        ";
            // line 31
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 31, $this->source); })()), "message", [], "any", false, false, false, 31), "html", null, true);
            echo "

                    </div>
                ";
        }
        // line 35
        echo "                <form action=\"";
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("_grase_security_check");
        echo "\" method=\"post\">
                    <div class=\"form-group has-feedback\">
                        <input type=\"text\" class=\"form-control\" placeholder=\"Username\" id=\"username\" name=\"_username\" value=\"";
        // line 37
        echo twig_escape_filter($this->env, (isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 37, $this->source); })()), "html", null, true);
        echo "\" />
                        <span class=\"glyphicon glyphicon-envelope form-control-feedback\"></span>
                    </div>
                    <div class=\"form-group has-feedback\">
                        <input type=\"password\" class=\"form-control\" placeholder=\"Password\"  id=\"password\" name=\"_password\"/>
                        <span class=\"glyphicon glyphicon-lock form-control-feedback\"></span>
                    </div>
                    <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">Sign In</button>

                </form>
                ";
        // line 58
        echo "
            </div><!-- /.login-box-body -->
        </div>
    </div>

    <div style=\"width: 100%\">
    ";
        // line 64
        $this->displayBlock('footer', $context, $blocks);
        // line 65
        echo "    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 64
    public function block_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        $this->displayParentBlock("footer", $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 68
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 69
        echo "    ";
        $this->displayParentBlock("stylesheets", $context, $blocks);
        echo "
    <style>
        .main-footer {
            margin-left: 0 !important;
            flex-shrink: 0 !important;
            padding-bottom: 24px !important;

        }
        .login-box {
            flex: 1 0 auto;
        }
        html, body {
            height: 100%;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "login.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  226 => 69,  216 => 68,  197 => 64,  186 => 65,  184 => 64,  176 => 58,  163 => 37,  157 => 35,  150 => 31,  147 => 30,  145 => 29,  139 => 25,  134 => 22,  132 => 21,  126 => 18,  121 => 15,  119 => 14,  113 => 11,  109 => 9,  99 => 8,  80 => 6,  62 => 4,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}


{% block navbar %}{% endblock %}

{% block bodyclass %}hold-transition login-page{% endblock %}

{% block body %}
    <div class=\"login-box\">
        <div class=\"login-logo\">
            <img src=\"{{ asset('build/images/grase_512.png') }}\" height=\"100px\"/><br/><a href=\"\"><b>Grase</b>Hotspot</a>
        </div><!-- /.login-logo -->

        {% if firstRunWizardNeeded  %}
            <!-- First run wizard warning -->
            <div class=\"card card-danger width\">
                <div class=\"card-header\">
                    <h5><i class=\"material-icons\">warning</i>{% trans %}login.first-run-wizard.warning.title{% endtrans %}</h5>
                </div>
                <div class=\"card-body\">
                    {% trans %}login.first-run-wizard.warning.body{% endtrans %}
                </div>
            </div>
        {% endif %}

        <div class=\"card\">
            <div class=\"login-box-body card-body\">
                <p class=\"login-box-msg\">Sign in to access the Admin area</p>
                {% if error %}
                    <div class=\"alert alert-danger show\" role=\"alert\">
                        {{ error.message }}

                    </div>
                {% endif %}
                <form action=\"{{ path(\"_grase_security_check\") }}\" method=\"post\">
                    <div class=\"form-group has-feedback\">
                        <input type=\"text\" class=\"form-control\" placeholder=\"Username\" id=\"username\" name=\"_username\" value=\"{{ last_username }}\" />
                        <span class=\"glyphicon glyphicon-envelope form-control-feedback\"></span>
                    </div>
                    <div class=\"form-group has-feedback\">
                        <input type=\"password\" class=\"form-control\" placeholder=\"Password\"  id=\"password\" name=\"_password\"/>
                        <span class=\"glyphicon glyphicon-lock form-control-feedback\"></span>
                    </div>
                    <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">Sign In</button>

                </form>
                {#

                <div class=\"social-auth-links text-center\">
                    <p>- OR -</p>
                    <a href=\"#\" class=\"btn btn-block btn-social btn-facebook btn-flat\"><i class=\"fa fa-facebook\"></i> Sign in using Facebook</a>
                    <a href=\"#\" class=\"btn btn-block btn-social btn-google-plus btn-flat\"><i class=\"fa fa-google-plus\"></i> Sign in using Google+</a>
                </div><!-- /.social-auth-links -->

                <a href=\"#\">I forgot my password</a><br>
                <a href=\"register.html\" class=\"text-center\">Register a new membership</a>
                #}

            </div><!-- /.login-box-body -->
        </div>
    </div>

    <div style=\"width: 100%\">
    {% block footer %}{{ parent() }}{% endblock %}
    </div>
{% endblock %}

{% block stylesheets %}
    {{ parent() }}
    <style>
        .main-footer {
            margin-left: 0 !important;
            flex-shrink: 0 !important;
            padding-bottom: 24px !important;

        }
        .login-box {
            flex: 1 0 auto;
        }
        html, body {
            height: 100%;
        }
    </style>
{% endblock %}
", "login.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/login.html.twig");
    }
}
