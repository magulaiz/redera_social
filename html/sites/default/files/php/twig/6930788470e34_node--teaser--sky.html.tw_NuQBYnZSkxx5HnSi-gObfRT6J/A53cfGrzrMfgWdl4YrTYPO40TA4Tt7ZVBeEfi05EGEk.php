<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig */
class __TwigTemplate_e7e6f136cf112ec8fb7bc25f67656cf3 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'card_body' => [$this, 'block_card_body'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "node--teaser.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("node--teaser.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["display_submitted", "content"]);    }

    // line 3
    public function block_card_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 4
        yield "
  ";
        // line 5
        if (($context["display_submitted"] ?? null)) {
            // line 6
            yield "    <div class=\"teaser__not-icon\">
      ";
            // line 7
            yield from             $this->loadTemplate("themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 7, "714439595")->unwrap()->yield($context);
            // line 19
            yield "    </div>
  ";
        }
        // line 21
        yield "
  ";
        // line 22
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "group_name", [], "any", false, false, true, 22)) {
            // line 23
            yield "    ";
            yield from             $this->loadTemplate("themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 23, "935844442")->unwrap()->yield($context);
            // line 31
            yield "  ";
        }
        // line 32
        yield "
  ";
        // line 33
        yield from         $this->loadTemplate("themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 33, "1460102088")->unwrap()->yield($context);
        // line 36
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  84 => 36,  82 => 33,  79 => 32,  76 => 31,  73 => 23,  71 => 22,  68 => 21,  64 => 19,  62 => 7,  59 => 6,  57 => 5,  54 => 4,  50 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"node--teaser.html.twig\" %}

{% block card_body %}

  {% if display_submitted %}
    <div class=\"teaser__not-icon\">
      {% embed \"node--teaser__field.html.twig\" %}
        {%- block field_icon -%} account_circle {%- endblock -%}
        {%- block svg_title -%} <title>{% trans %}Author name{% endtrans %}</title> {%- endblock -%}
        {%- block field_value %}
          <div class=\"teaser__published\">
            <span class=\"sr-only\">{% trans %}Created on{% endtrans %} </span>
            <div class=\"teaser__published-date\">{{ date }} <span aria-hidden=\"true\">&bullet;</span></div>
            <span class=\"sr-only\"> {% trans %}by{% endtrans %} </span>
            <div class=\"teaser__published-author\">{{ author }}</div>
          </div>
        {%- endblock -%}
      {% endembed %}
    </div>
  {% endif %}

  {% if content.group_name %}
    {% embed \"node--teaser__field.html.twig\" %}
      {%- block field_icon -%} group {%- endblock -%}
      {% block svg_title %} <title>{% trans %}This content is posted in{% endtrans %}</title> {%- endblock -%}
      {%- block field_value -%}
        <span class=\"sr-only\">{% trans %}This content is posted in{% endtrans %} </span>
        {{ content.group_name }}
      {%- endblock -%}
    {% endembed %}
  {% endif %}

  {% embed \"node--teaser__body.html.twig\" %}
    {% block field_body %} {{ content.body }} {% endblock %}
  {% endembed %}

{% endblock %}
", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("if" => 5, "embed" => 7);
        static $filters = array();
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['if', 'embed'],
                [],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}


/* themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig */
class __TwigTemplate_e7e6f136cf112ec8fb7bc25f67656cf3___714439595 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'field_icon' => [$this, 'block_field_icon'],
            'svg_title' => [$this, 'block_svg_title'],
            'field_value' => [$this, 'block_field_value'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doGetParent(array $context)
    {
        // line 7
        return "node--teaser__field.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("node--teaser__field.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 7);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["date", "author"]);    }

    // line 8
    public function block_field_icon($context, array $blocks = [])
    {
        $macros = $this->macros;
        yield "account_circle";
        return; yield '';
    }

    // line 9
    public function block_svg_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        yield "<title>";
        echo t("Author name", array());
        yield "</title>";
        return; yield '';
    }

    // line 10
    public function block_field_value($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 11
        yield "          <div class=\"teaser__published\">
            <span class=\"sr-only\">";
        // line 12
        echo t("Created on", array());
        yield " </span>
            <div class=\"teaser__published-date\">";
        // line 13
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["date"] ?? null), 13, $this->source), "html", null, true);
        yield " <span aria-hidden=\"true\">&bullet;</span></div>
            <span class=\"sr-only\"> ";
        // line 14
        echo t("by", array());
        yield " </span>
            <div class=\"teaser__published-author\">";
        // line 15
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["author"] ?? null), 15, $this->source), "html", null, true);
        yield "</div>
          </div>";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  259 => 15,  255 => 14,  251 => 13,  247 => 12,  244 => 11,  240 => 10,  230 => 9,  222 => 8,  210 => 7,  84 => 36,  82 => 33,  79 => 32,  76 => 31,  73 => 23,  71 => 22,  68 => 21,  64 => 19,  62 => 7,  59 => 6,  57 => 5,  54 => 4,  50 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"node--teaser.html.twig\" %}

{% block card_body %}

  {% if display_submitted %}
    <div class=\"teaser__not-icon\">
      {% embed \"node--teaser__field.html.twig\" %}
        {%- block field_icon -%} account_circle {%- endblock -%}
        {%- block svg_title -%} <title>{% trans %}Author name{% endtrans %}</title> {%- endblock -%}
        {%- block field_value %}
          <div class=\"teaser__published\">
            <span class=\"sr-only\">{% trans %}Created on{% endtrans %} </span>
            <div class=\"teaser__published-date\">{{ date }} <span aria-hidden=\"true\">&bullet;</span></div>
            <span class=\"sr-only\"> {% trans %}by{% endtrans %} </span>
            <div class=\"teaser__published-author\">{{ author }}</div>
          </div>
        {%- endblock -%}
      {% endembed %}
    </div>
  {% endif %}

  {% if content.group_name %}
    {% embed \"node--teaser__field.html.twig\" %}
      {%- block field_icon -%} group {%- endblock -%}
      {% block svg_title %} <title>{% trans %}This content is posted in{% endtrans %}</title> {%- endblock -%}
      {%- block field_value -%}
        <span class=\"sr-only\">{% trans %}This content is posted in{% endtrans %} </span>
        {{ content.group_name }}
      {%- endblock -%}
    {% endembed %}
  {% endif %}

  {% embed \"node--teaser__body.html.twig\" %}
    {% block field_body %} {{ content.body }} {% endblock %}
  {% endembed %}

{% endblock %}
", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("trans" => 9);
        static $filters = array("escape" => 13);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['trans'],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}


/* themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig */
class __TwigTemplate_e7e6f136cf112ec8fb7bc25f67656cf3___935844442 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'field_icon' => [$this, 'block_field_icon'],
            'svg_title' => [$this, 'block_svg_title'],
            'field_value' => [$this, 'block_field_value'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doGetParent(array $context)
    {
        // line 23
        return "node--teaser__field.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("node--teaser__field.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 23);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["content"]);    }

    // line 24
    public function block_field_icon($context, array $blocks = [])
    {
        $macros = $this->macros;
        yield "group";
        return; yield '';
    }

    // line 25
    public function block_svg_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        yield " <title>";
        echo t("This content is posted in", array());
        yield "</title>";
        return; yield '';
    }

    // line 26
    public function block_field_value($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 27
        yield "<span class=\"sr-only\">";
        echo t("This content is posted in", array());
        yield " </span>
        ";
        // line 28
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "group_name", [], "any", false, false, true, 28), 28, $this->source), "html", null, true);
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  425 => 28,  420 => 27,  416 => 26,  406 => 25,  398 => 24,  386 => 23,  259 => 15,  255 => 14,  251 => 13,  247 => 12,  244 => 11,  240 => 10,  230 => 9,  222 => 8,  210 => 7,  84 => 36,  82 => 33,  79 => 32,  76 => 31,  73 => 23,  71 => 22,  68 => 21,  64 => 19,  62 => 7,  59 => 6,  57 => 5,  54 => 4,  50 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"node--teaser.html.twig\" %}

{% block card_body %}

  {% if display_submitted %}
    <div class=\"teaser__not-icon\">
      {% embed \"node--teaser__field.html.twig\" %}
        {%- block field_icon -%} account_circle {%- endblock -%}
        {%- block svg_title -%} <title>{% trans %}Author name{% endtrans %}</title> {%- endblock -%}
        {%- block field_value %}
          <div class=\"teaser__published\">
            <span class=\"sr-only\">{% trans %}Created on{% endtrans %} </span>
            <div class=\"teaser__published-date\">{{ date }} <span aria-hidden=\"true\">&bullet;</span></div>
            <span class=\"sr-only\"> {% trans %}by{% endtrans %} </span>
            <div class=\"teaser__published-author\">{{ author }}</div>
          </div>
        {%- endblock -%}
      {% endembed %}
    </div>
  {% endif %}

  {% if content.group_name %}
    {% embed \"node--teaser__field.html.twig\" %}
      {%- block field_icon -%} group {%- endblock -%}
      {% block svg_title %} <title>{% trans %}This content is posted in{% endtrans %}</title> {%- endblock -%}
      {%- block field_value -%}
        <span class=\"sr-only\">{% trans %}This content is posted in{% endtrans %} </span>
        {{ content.group_name }}
      {%- endblock -%}
    {% endembed %}
  {% endif %}

  {% embed \"node--teaser__body.html.twig\" %}
    {% block field_body %} {{ content.body }} {% endblock %}
  {% endembed %}

{% endblock %}
", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("trans" => 25);
        static $filters = array("escape" => 28);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['trans'],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}


/* themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig */
class __TwigTemplate_e7e6f136cf112ec8fb7bc25f67656cf3___1460102088 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'field_body' => [$this, 'block_field_body'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doGetParent(array $context)
    {
        // line 33
        return "node--teaser__body.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("node--teaser__body.html.twig", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", 33);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["content"]);    }

    // line 34
    public function block_field_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        yield " ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "body", [], "any", false, false, true, 34), 34, $this->source), "html", null, true);
        yield " ";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  560 => 34,  548 => 33,  425 => 28,  420 => 27,  416 => 26,  406 => 25,  398 => 24,  386 => 23,  259 => 15,  255 => 14,  251 => 13,  247 => 12,  244 => 11,  240 => 10,  230 => 9,  222 => 8,  210 => 7,  84 => 36,  82 => 33,  79 => 32,  76 => 31,  73 => 23,  71 => 22,  68 => 21,  64 => 19,  62 => 7,  59 => 6,  57 => 5,  54 => 4,  50 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"node--teaser.html.twig\" %}

{% block card_body %}

  {% if display_submitted %}
    <div class=\"teaser__not-icon\">
      {% embed \"node--teaser__field.html.twig\" %}
        {%- block field_icon -%} account_circle {%- endblock -%}
        {%- block svg_title -%} <title>{% trans %}Author name{% endtrans %}</title> {%- endblock -%}
        {%- block field_value %}
          <div class=\"teaser__published\">
            <span class=\"sr-only\">{% trans %}Created on{% endtrans %} </span>
            <div class=\"teaser__published-date\">{{ date }} <span aria-hidden=\"true\">&bullet;</span></div>
            <span class=\"sr-only\"> {% trans %}by{% endtrans %} </span>
            <div class=\"teaser__published-author\">{{ author }}</div>
          </div>
        {%- endblock -%}
      {% endembed %}
    </div>
  {% endif %}

  {% if content.group_name %}
    {% embed \"node--teaser__field.html.twig\" %}
      {%- block field_icon -%} group {%- endblock -%}
      {% block svg_title %} <title>{% trans %}This content is posted in{% endtrans %}</title> {%- endblock -%}
      {%- block field_value -%}
        <span class=\"sr-only\">{% trans %}This content is posted in{% endtrans %} </span>
        {{ content.group_name }}
      {%- endblock -%}
    {% endembed %}
  {% endif %}

  {% embed \"node--teaser__body.html.twig\" %}
    {% block field_body %} {{ content.body }} {% endblock %}
  {% endembed %}

{% endblock %}
", "themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/node/node--teaser--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array();
        static $filters = array("escape" => 34);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                [],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
