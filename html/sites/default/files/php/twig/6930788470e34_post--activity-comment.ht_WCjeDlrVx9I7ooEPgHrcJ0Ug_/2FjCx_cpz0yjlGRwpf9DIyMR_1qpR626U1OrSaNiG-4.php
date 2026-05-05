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

/* themes/contrib/socialbase/templates/post/post--activity-comment.html.twig */
class __TwigTemplate_047f1582e1cd5616ec67b366308cf14a extends Template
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
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 19
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/comment"), "html", null, true);
        yield "

";
        // line 22
        $context["classes"] = ["margin-top-s", ((        // line 24
($context["logged_in"] ?? null)) ? ("margin-bottom-m") : (""))];
        // line 27
        yield "
  <hr class=\"ruler-sm\">

  <div class=\"media\">
    <div class=\"media-left avatar\">
      ";
        // line 32
        if (($context["author_picture"] ?? null)) {
            // line 33
            yield "        ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["author_picture"] ?? null), 33, $this->source), "html", null, true);
            yield "
      ";
        }
        // line 35
        yield "    </div>
    <div class=\"media-body\">
      <div class=\"media-heading text-m\">
        ";
        // line 38
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "user_id", [], "any", false, false, true, 38)) {
            // line 39
            yield "          ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "user_id", [], "any", false, false, true, 39), 39, $this->source), "html", null, true);
            yield "
        ";
        }
        // line 41
        yield "        <div class=\"post-date\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["date"] ?? null), 41, $this->source), "html", null, true);
        yield "
            ";
        // line 42
        if ((($context["visibility_icon"] ?? null) && ($context["visibility_label"] ?? null))) {
            // line 43
            yield "              <svg class=\"margin-left-s icon-visibility\">
                <title>";
            // line 44
            echo t("Visibility", array());
            yield "</title>
                <use xlink:href=\"#icon-";
            // line 45
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["visibility_icon"] ?? null), 45, $this->source), "html", null, true);
            yield "\"></use>
              </svg>
              <strong>";
            // line 47
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["visibility_label"] ?? null), 47, $this->source), "html", null, true);
            yield "</strong>
            ";
        }
        // line 49
        yield "        </div>
      </div>
    </div>
  </div>

<div";
        // line 54
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 54), 54, $this->source), "html", null, true);
        yield ">
  ";
        // line 55
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post", [], "any", false, false, true, 55)) {
            // line 56
            yield "    ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post", [], "any", false, false, true, 56), 56, $this->source), "html", null, true);
            yield "
  ";
        }
        // line 58
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["logged_in", "author_picture", "content", "date", "visibility_icon", "visibility_label", "attributes"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/post/post--activity-comment.html.twig";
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
        return array (  119 => 58,  113 => 56,  111 => 55,  107 => 54,  100 => 49,  95 => 47,  90 => 45,  86 => 44,  83 => 43,  81 => 42,  76 => 41,  70 => 39,  68 => 38,  63 => 35,  57 => 33,  55 => 32,  48 => 27,  46 => 24,  45 => 22,  40 => 19,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
* @file post-activity-comment.html.twig
* @deprecated
*
* The template is not used anymore since comments are aggegrated with
* the post itself. If a developer disables aggegration of comments
* this template will be used again.
*
* Available variables:
* - content: A list of content items. Use 'content' to print all content, or
* - attributes: HTML attributes for the container element.
*
* @see template_preprocess_post()
*
* @ingroup themeable
*/
#}
{{ attach_library('socialbase/comment') }}

{%
  set classes = [
    'margin-top-s',
    logged_in ? 'margin-bottom-m',
  ]
%}

  <hr class=\"ruler-sm\">

  <div class=\"media\">
    <div class=\"media-left avatar\">
      {% if author_picture %}
        {{ author_picture }}
      {% endif %}
    </div>
    <div class=\"media-body\">
      <div class=\"media-heading text-m\">
        {% if content.user_id %}
          {{ content.user_id }}
        {% endif %}
        <div class=\"post-date\">{{ date }}
            {% if visibility_icon and visibility_label %}
              <svg class=\"margin-left-s icon-visibility\">
                <title>{% trans %} Visibility {% endtrans %}</title>
                <use xlink:href=\"#icon-{{ visibility_icon }}\"></use>
              </svg>
              <strong>{{ visibility_label }}</strong>
            {% endif %}
        </div>
      </div>
    </div>
  </div>

<div{{ attributes.addClass(classes) }}>
  {% if content.field_post %}
    {{ content.field_post }}
  {% endif %}
</div>
", "themes/contrib/socialbase/templates/post/post--activity-comment.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/post/post--activity-comment.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 22, "if" => 32, "trans" => 44);
        static $filters = array("escape" => 19);
        static $functions = array("attach_library" => 19);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'trans'],
                ['escape'],
                ['attach_library'],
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
