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

/* user_edit.html.twig */
class __TwigTemplate_dbcfaa2183844c7a7f5a9452a5464160 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'page_title' => [$this, 'block_page_title'],
            'page_subtitle' => [$this, 'block_page_subtitle'],
            'content' => [$this, 'block_content'],
            'javascripts_inline' => [$this, 'block_javascripts_inline'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "layout.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user_edit.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user_edit.html.twig"));

        $this->parent = $this->loadTemplate("layout.html.twig", "user_edit.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    public function block_page_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        // line 4
        echo "    ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Edit User", [], "messages");
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 7
    public function block_page_subtitle($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_subtitle"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_subtitle"));

        // line 8
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 8, $this->source); })()), "name", [], "any", false, false, false, 8), "html", null, true);
        echo "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 11
    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 12
        echo "
    <div class=\"col-xs-12\">
        <div class=\"card\">
            <div class=\"card-header\">
                <h3 class=\"card-title\">";
        // line 16
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Edit User", [], "messages");
        echo "</h3>
            </div>
            <div class=\"card-body\">
                ";
        // line 19
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 19, $this->source); })()), 'form_start');
        echo "

                <div class=\"my-custom-class-for-errors\">
                    ";
        // line 22
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 22, $this->source); })()), 'errors');
        echo "
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        ";
        // line 27
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 27, $this->source); })()), "username", [], "any", false, false, false, 27), 'row');
        echo "
                        <div class=\"form-group\">
                            ";
        // line 29
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 29, $this->source); })()), "password", [], "any", false, false, false, 29), 'label');
        echo "
                            <div class=\"input-group\">
                            ";
        // line 31
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 31, $this->source); })()), "password", [], "any", false, false, false, 31), 'widget');
        echo "
                            <span class=\"input-group-append\">
                                <button type=\"button\" class=\"btn btn-dark\" id=\"generatePasswordButton\"><i class=\"material-icons small\">refresh</i> ";
        // line 33
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Generate", [], "messages");
        echo "</button>
                            </span>
                            </div>
                            ";
        // line 36
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 36, $this->source); })()), "password", [], "any", false, false, false, 36), 'help');
        echo "
                            ";
        // line 38
        echo "                        </div>


                        ";
        // line 41
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 41, $this->source); })()), "comment", [], "any", false, false, false, 41), 'row');
        echo "
                        ";
        // line 42
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 42, $this->source); })()), "primaryGroup", [], "any", false, false, false, 42), 'row');
        echo "
                    </div>
                    <div class=\"col-xs-12 col-lg-6\">
                        ";
        // line 45
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 45, $this->source); })()), "dataLimit", [], "any", false, false, false, 45), 'row');
        echo "
                        ";
        // line 46
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 46, $this->source); })()), "timeLimit", [], "any", false, false, false, 46), 'row');
        echo "
                        ";
        // line 47
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 47, $this->source); })()), "lockMessage", [], "any", false, false, false, 47), 'row');
        echo "
                        ";
        // line 48
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 48, $this->source); })()), "save", [], "any", false, false, false, 48), 'row');
        echo "
                    </div>
                </div>

                ";
        // line 52
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 52, $this->source); })()), 'rest');
        echo "
                ";
        // line 53
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["user_form"]) || array_key_exists("user_form", $context) ? $context["user_form"] : (function () { throw new RuntimeError('Variable "user_form" does not exist.', 53, $this->source); })()), 'form_end');
        echo "
            </div>

            ";
        // line 56
        if (array_key_exists("user_reset_expiry_form", $context)) {
            // line 57
            echo "            <div class=\"card-body\">
                ";
            // line 58
            echo             $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["user_reset_expiry_form"]) || array_key_exists("user_reset_expiry_form", $context) ? $context["user_reset_expiry_form"] : (function () { throw new RuntimeError('Variable "user_reset_expiry_form" does not exist.', 58, $this->source); })()), 'form_start');
            echo "
                <div class=\"my-custom-class-for-errors\">
                    ";
            // line 60
            echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["user_reset_expiry_form"]) || array_key_exists("user_reset_expiry_form", $context) ? $context["user_reset_expiry_form"] : (function () { throw new RuntimeError('Variable "user_reset_expiry_form" does not exist.', 60, $this->source); })()), 'errors');
            echo "
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        <div class=\"form-group\">
                            <label >";
            // line 66
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.form.user.expireAfter.label", [], "messages");
            echo "</label>
                            <input class=\"form-control\" disabled=\"disabled\"
                                   value=\"";
            // line 68
            if (twig_get_attribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 68, $this->source); })()), "expireAfter", [], "any", false, false, false, 68)) {
                echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 68, $this->source); })()), "expireAfter", [], "any", false, false, false, 68), "html", null, true);
            } else {
                echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.form.user.expireAfter.none", [], "messages");
            }
            echo "\">
                        </div>
                        ";
            // line 70
            echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["user_reset_expiry_form"]) || array_key_exists("user_reset_expiry_form", $context) ? $context["user_reset_expiry_form"] : (function () { throw new RuntimeError('Variable "user_reset_expiry_form" does not exist.', 70, $this->source); })()), "expiry", [], "any", false, false, false, 70), 'row');
            echo "
                        ";
            // line 71
            echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["user_reset_expiry_form"]) || array_key_exists("user_reset_expiry_form", $context) ? $context["user_reset_expiry_form"] : (function () { throw new RuntimeError('Variable "user_reset_expiry_form" does not exist.', 71, $this->source); })()), 'rest');
            echo "
                        ";
            // line 72
            echo             $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["user_reset_expiry_form"]) || array_key_exists("user_reset_expiry_form", $context) ? $context["user_reset_expiry_form"] : (function () { throw new RuntimeError('Variable "user_reset_expiry_form" does not exist.', 72, $this->source); })()), 'form_end');
            echo "
                    </div>

                    <div class=\"col-xs-12 col-lg-6\">
                        <h2 >";
            // line 76
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.form.user.delete.label", [], "messages");
            echo "</h2>
                        <p>";
            // line 77
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.form.user.delete.warning", [], "messages");
            echo "</p>
                        ";
            // line 78
            echo             $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["user_delete_form"]) || array_key_exists("user_delete_form", $context) ? $context["user_delete_form"] : (function () { throw new RuntimeError('Variable "user_delete_form" does not exist.', 78, $this->source); })()), 'form');
            echo "
                    </div>
                </div>

            </div>
            ";
        }
        // line 84
        echo "
        </div>
    </div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 90
    public function block_javascripts_inline($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts_inline"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts_inline"));

        // line 91
        echo "    <script>
        function pageJs(\$) {
            // Ensure that when a user types customs values we clear the dropdowns
            \$('#user_dataLimit_dataLimitCustom').change(function () {
                if (\$('#user_dataLimit_dataLimitCustom').val() != '') {
                    \$('#user_dataLimit_dataLimitDropdown').val('');
                }
            });
            \$('#user_timeLimit_timeLimitCustom').change(function () {
                if (\$('#user_timeLimit_timeLimitCustom').val() != '') {
                    \$('#user_timeLimit_timeLimitDropdown').val('');
                }
            });

            // Allow the user to auto generate a new password for the account
            \$('#generatePasswordButton').click(function () {
                \$.ajax(Routing.generate('grase_api_generate_password', null, true))
                    .done(function(data) {
                        \$('#user_password').val(data);
                    });

            });

            // Ensure we confirm before deleting the user
            \$('#user_delete_delete').click(function () {
                return confirm('";
        // line 116
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.form.user.submit.delete.confirm.%username%", ["%username%" => twig_get_attribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 116, $this->source); })()), "username", [], "any", false, false, false, 116)], "messages");
        echo "');
            })
        };
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "user_edit.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  325 => 116,  298 => 91,  288 => 90,  274 => 84,  265 => 78,  261 => 77,  257 => 76,  250 => 72,  246 => 71,  242 => 70,  233 => 68,  228 => 66,  219 => 60,  214 => 58,  211 => 57,  209 => 56,  203 => 53,  199 => 52,  192 => 48,  188 => 47,  184 => 46,  180 => 45,  174 => 42,  170 => 41,  165 => 38,  161 => 36,  155 => 33,  150 => 31,  145 => 29,  140 => 27,  132 => 22,  126 => 19,  120 => 16,  114 => 12,  104 => 11,  92 => 8,  82 => 7,  71 => 4,  61 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"layout.html.twig\" %}

{% block page_title %}
    {% trans %}Edit User{% endtrans %}
{% endblock page_title %}

{% block page_subtitle %}
{{ group.name }}
{% endblock page_subtitle %}

{% block content %}

    <div class=\"col-xs-12\">
        <div class=\"card\">
            <div class=\"card-header\">
                <h3 class=\"card-title\">{% trans %}Edit User{% endtrans %}</h3>
            </div>
            <div class=\"card-body\">
                {{ form_start(user_form) }}

                <div class=\"my-custom-class-for-errors\">
                    {{ form_errors(user_form) }}
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        {{ form_row(user_form.username) }}
                        <div class=\"form-group\">
                            {{ form_label(user_form.password) }}
                            <div class=\"input-group\">
                            {{ form_widget(user_form.password) }}
                            <span class=\"input-group-append\">
                                <button type=\"button\" class=\"btn btn-dark\" id=\"generatePasswordButton\"><i class=\"material-icons small\">refresh</i> {% trans %}Generate{% endtrans %}</button>
                            </span>
                            </div>
                            {{  form_help(user_form.password) }}
                            {# TODO add password strength to this page #}
                        </div>


                        {{ form_row(user_form.comment) }}
                        {{ form_row(user_form.primaryGroup) }}
                    </div>
                    <div class=\"col-xs-12 col-lg-6\">
                        {{ form_row(user_form.dataLimit) }}
                        {{ form_row(user_form.timeLimit) }}
                        {{ form_row(user_form.lockMessage) }}
                        {{ form_row(user_form.save) }}
                    </div>
                </div>

                {{ form_rest(user_form) }}
                {{ form_end(user_form) }}
            </div>

            {% if user_reset_expiry_form is defined %}
            <div class=\"card-body\">
                {{ form_start(user_reset_expiry_form) }}
                <div class=\"my-custom-class-for-errors\">
                    {{ form_errors(user_reset_expiry_form) }}
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        <div class=\"form-group\">
                            <label >{% trans %}grase.form.user.expireAfter.label{% endtrans %}</label>
                            <input class=\"form-control\" disabled=\"disabled\"
                                   value=\"{% if user.expireAfter %}{{ user.expireAfter }}{% else %}{% trans %}grase.form.user.expireAfter.none{% endtrans %}{% endif %}\">
                        </div>
                        {{ form_row(user_reset_expiry_form.expiry) }}
                        {{ form_rest(user_reset_expiry_form) }}
                        {{ form_end(user_reset_expiry_form) }}
                    </div>

                    <div class=\"col-xs-12 col-lg-6\">
                        <h2 >{% trans %}grase.form.user.delete.label{% endtrans %}</h2>
                        <p>{% trans %}grase.form.user.delete.warning{% endtrans %}</p>
                        {{ form(user_delete_form) }}
                    </div>
                </div>

            </div>
            {% endif %}

        </div>
    </div>

{% endblock %}

{% block javascripts_inline %}
    <script>
        function pageJs(\$) {
            // Ensure that when a user types customs values we clear the dropdowns
            \$('#user_dataLimit_dataLimitCustom').change(function () {
                if (\$('#user_dataLimit_dataLimitCustom').val() != '') {
                    \$('#user_dataLimit_dataLimitDropdown').val('');
                }
            });
            \$('#user_timeLimit_timeLimitCustom').change(function () {
                if (\$('#user_timeLimit_timeLimitCustom').val() != '') {
                    \$('#user_timeLimit_timeLimitDropdown').val('');
                }
            });

            // Allow the user to auto generate a new password for the account
            \$('#generatePasswordButton').click(function () {
                \$.ajax(Routing.generate('grase_api_generate_password', null, true))
                    .done(function(data) {
                        \$('#user_password').val(data);
                    });

            });

            // Ensure we confirm before deleting the user
            \$('#user_delete_delete').click(function () {
                return confirm('{% trans with {'%username%': user.username} %}grase.form.user.submit.delete.confirm.%username%{% endtrans %}');
            })
        };
    </script>
{% endblock %}
", "user_edit.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/user_edit.html.twig");
    }
}
