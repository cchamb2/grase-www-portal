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

/* network_settings.html.twig */
class __TwigTemplate_c428d8e555bf3cb921d891226e627776 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'page_title' => [$this, 'block_page_title'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "network_settings.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "network_settings.html.twig"));

        $this->parent = $this->loadTemplate("layout.html.twig", "network_settings.html.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.network-settings.title", [], "messages");
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 8
    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 9
        echo "
    <div class=\"col-xs-12\">
        <div class=\"card\">
            <div class=\"card-header\">
                <h3 class=\"card-title\">";
        // line 13
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.network-settings.title", [], "messages");
        echo "</h3>
            </div>
            <div class=\"card-body\">
                ";
        // line 16
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.network-settings.information", [], "messages");
        // line 17
        echo "                ";
        // line 18
        echo "                ";
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 18, $this->source); })()), 'form_start');
        echo "

                <div class=\"my-custom-class-for-errors\">
                    ";
        // line 21
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 21, $this->source); })()), 'errors');
        echo "
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        ";
        // line 26
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 26, $this->source); })()), "lanIpAddress", [], "any", false, false, false, 26), 'row');
        echo "
                        ";
        // line 27
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 27, $this->source); })()), "lanNetworkMask", [], "any", false, false, false, 27), 'row');
        echo "
                        ";
        // line 28
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 28, $this->source); })()), "lanNetworkInterface", [], "any", false, false, false, 28), 'row');
        echo "
                        ";
        // line 29
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 29, $this->source); })()), "wanNetworkInterface", [], "any", false, false, false, 29), 'row');
        echo "
                    </div>
                    <div class=\"col-xs-12 col-lg-6\">
                        ";
        // line 32
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 32, $this->source); })()), "dnsServers", [], "any", false, false, false, 32), 'row');
        echo "
                        ";
        // line 33
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 33, $this->source); })()), "bogusNxDomains", [], "any", false, false, false, 33), 'row');
        echo "
                    </div>
                </div>

                ";
        // line 37
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 37, $this->source); })()), 'rest');
        echo "
                ";
        // line 38
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["networkSettingsForm"]) || array_key_exists("networkSettingsForm", $context) ? $context["networkSettingsForm"] : (function () { throw new RuntimeError('Variable "networkSettingsForm" does not exist.', 38, $this->source); })()), 'form_end');
        echo "
            </div>

        </div>
    </div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 45
    public function block_javascripts_inline($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts_inline"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts_inline"));

        // line 46
        echo "    <script>

        function pageJs(\$) {

            function setup_add_dns_servers() {
                // Setup add for the DNS Servers
                var \$collectionHolder;

                // setup an \"add a tag\" link
                var \$addNewButton = \$('<a class=\"add_dnsServers_button\"><i class=\"material-icons\">add_circle</i></a>');
                var \$newLinkDiv = \$('<div></div>').append(\$addNewButton);

                // Get the div that holds the collection and add the add buttont
                \$collectionHolder = \$('#network_settings_dnsServers').append(\$newLinkDiv);

                // count the current form inputs we have (e.g. 2), use that as the new
                // index when inserting a new item (e.g. 2)
                \$collectionHolder.data('index', \$collectionHolder.find('input').length);

                \$addNewButton.on('click', function (e) {
                    // add a new tag form (see next code block)
                    addInputPrototype(\$collectionHolder, \$newLinkDiv);
                });
            }

            function setup_add_bogus_nx_servers() {
                // Setup add for the Bogus NX Domains Servers
                var \$collectionHolder;

                // setup an \"add a tag\" link
                var \$addNewButton = \$('<a class=\"add_bogusNxDomains_button\"><i class=\"material-icons\">add_circle</i></a>');
                var \$newLinkDiv = \$('<div></div>').append(\$addNewButton);

                // Get the div that holds the collection and add the add buttont
                \$collectionHolder = \$('#network_settings_bogusNxDomains').append(\$newLinkDiv);

                // count the current form inputs we have (e.g. 2), use that as the new
                // index when inserting a new item (e.g. 2)
                \$collectionHolder.data('index', \$collectionHolder.find('input').length);

                \$addNewButton.on('click', function (e) {
                    // add a new tag form (see next code block)
                    addInputPrototype(\$collectionHolder, \$newLinkDiv);
                });
            }

            function addInputPrototype(\$collectionHolder, \$newButtonElement) {
                // Get the data-prototype explained earlier
                var prototype = \$collectionHolder.data('prototype');

                // get the new index
                var index = \$collectionHolder.data('index');

                var newForm = prototype;
                // You need this only if you didn't set 'label' => false in your tags field in TaskType
                // Replace '__name__label__' in the prototype's HTML to
                // instead be a number based on how many items we have
                // newForm = newForm.replace(/__name__label__/g, index);

                // Replace '__name__' in the prototype's HTML to
                // instead be a number based on how many items we have
                newForm = newForm.replace(/__name__/g, index);

                // increase the index with one for the next item
                \$collectionHolder.data('index', index + 1);

                // Add the input before the add button
                \$newButtonElement.before(newForm);
            }

            setup_add_dns_servers();
            setup_add_bogus_nx_servers();
        }
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "network_settings.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  182 => 46,  172 => 45,  155 => 38,  151 => 37,  144 => 33,  140 => 32,  134 => 29,  130 => 28,  126 => 27,  122 => 26,  114 => 21,  107 => 18,  105 => 17,  103 => 16,  97 => 13,  91 => 9,  81 => 8,  70 => 4,  60 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"layout.html.twig\" %}

{% block page_title %}
    {% trans %}grase.network-settings.title{% endtrans %}
{% endblock page_title %}


{% block content %}

    <div class=\"col-xs-12\">
        <div class=\"card\">
            <div class=\"card-header\">
                <h3 class=\"card-title\">{% trans %}grase.network-settings.title{% endtrans %}</h3>
            </div>
            <div class=\"card-body\">
                {% trans %}grase.network-settings.information{% endtrans %}
                {# TODO Add Network config last updated/reloaded timestamps #}
                {{ form_start(networkSettingsForm) }}

                <div class=\"my-custom-class-for-errors\">
                    {{ form_errors(networkSettingsForm) }}
                </div>

                <div class=\"form-row\">
                    <div class=\"col-xs-12 col-lg-6\">
                        {{ form_row(networkSettingsForm.lanIpAddress) }}
                        {{ form_row(networkSettingsForm.lanNetworkMask) }}
                        {{ form_row(networkSettingsForm.lanNetworkInterface) }}
                        {{ form_row(networkSettingsForm.wanNetworkInterface) }}
                    </div>
                    <div class=\"col-xs-12 col-lg-6\">
                        {{ form_row(networkSettingsForm.dnsServers) }}
                        {{ form_row(networkSettingsForm.bogusNxDomains) }}
                    </div>
                </div>

                {{ form_rest(networkSettingsForm) }}
                {{ form_end(networkSettingsForm) }}
            </div>

        </div>
    </div>

{% endblock %}
{% block javascripts_inline %}
    <script>

        function pageJs(\$) {

            function setup_add_dns_servers() {
                // Setup add for the DNS Servers
                var \$collectionHolder;

                // setup an \"add a tag\" link
                var \$addNewButton = \$('<a class=\"add_dnsServers_button\"><i class=\"material-icons\">add_circle</i></a>');
                var \$newLinkDiv = \$('<div></div>').append(\$addNewButton);

                // Get the div that holds the collection and add the add buttont
                \$collectionHolder = \$('#network_settings_dnsServers').append(\$newLinkDiv);

                // count the current form inputs we have (e.g. 2), use that as the new
                // index when inserting a new item (e.g. 2)
                \$collectionHolder.data('index', \$collectionHolder.find('input').length);

                \$addNewButton.on('click', function (e) {
                    // add a new tag form (see next code block)
                    addInputPrototype(\$collectionHolder, \$newLinkDiv);
                });
            }

            function setup_add_bogus_nx_servers() {
                // Setup add for the Bogus NX Domains Servers
                var \$collectionHolder;

                // setup an \"add a tag\" link
                var \$addNewButton = \$('<a class=\"add_bogusNxDomains_button\"><i class=\"material-icons\">add_circle</i></a>');
                var \$newLinkDiv = \$('<div></div>').append(\$addNewButton);

                // Get the div that holds the collection and add the add buttont
                \$collectionHolder = \$('#network_settings_bogusNxDomains').append(\$newLinkDiv);

                // count the current form inputs we have (e.g. 2), use that as the new
                // index when inserting a new item (e.g. 2)
                \$collectionHolder.data('index', \$collectionHolder.find('input').length);

                \$addNewButton.on('click', function (e) {
                    // add a new tag form (see next code block)
                    addInputPrototype(\$collectionHolder, \$newLinkDiv);
                });
            }

            function addInputPrototype(\$collectionHolder, \$newButtonElement) {
                // Get the data-prototype explained earlier
                var prototype = \$collectionHolder.data('prototype');

                // get the new index
                var index = \$collectionHolder.data('index');

                var newForm = prototype;
                // You need this only if you didn't set 'label' => false in your tags field in TaskType
                // Replace '__name__label__' in the prototype's HTML to
                // instead be a number based on how many items we have
                // newForm = newForm.replace(/__name__label__/g, index);

                // Replace '__name__' in the prototype's HTML to
                // instead be a number based on how many items we have
                newForm = newForm.replace(/__name__/g, index);

                // increase the index with one for the next item
                \$collectionHolder.data('index', index + 1);

                // Add the input before the add button
                \$newButtonElement.before(newForm);
            }

            setup_add_dns_servers();
            setup_add_bogus_nx_servers();
        }
    </script>
{% endblock %}
", "network_settings.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/network_settings.html.twig");
    }
}
