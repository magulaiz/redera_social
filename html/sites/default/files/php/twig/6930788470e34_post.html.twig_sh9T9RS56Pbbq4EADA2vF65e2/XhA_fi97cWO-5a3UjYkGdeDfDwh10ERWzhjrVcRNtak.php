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

/* themes/contrib/socialbase/templates/post/post.html.twig */
class __TwigTemplate_a211c72e3d15542782fb0d7ec556c00d extends Template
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
        // line 18
        yield "
";
        // line 19
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/comment"), "html", null, true);
        yield "
";
        // line 20
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/post"), "html", null, true);
        yield "
";
        // line 21
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/page-node"), "html", null, true);
        yield "

";
        // line 24
        $context["classes"] = ["media", (( !        // line 26
($context["published"] ?? null)) ? ("post-unpublished") : (""))];
        // line 29
        yield "
<div class=\"card\">
  <div class=\"card__block\">

    <div class=\"media-wrapper\">
      <div ";
        // line 34
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 34), 34, $this->source), "html", null, true);
        yield ">
        <div class=\"media-left avatar\">
          ";
        // line 36
        if (($context["author_picture"] ?? null)) {
            // line 37
            yield "            ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["author_picture"] ?? null), 37, $this->source), "html", null, true);
            yield "
          ";
        }
        // line 39
        yield "        </div>
        <div class=\"media-body\">
          <div class=\"media-heading text-m\">
            ";
        // line 42
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "user_id", [], "any", false, false, true, 42)) {
            // line 43
            yield "              ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "user_id", [], "any", false, false, true, 43), 43, $this->source), "html", null, true);
            yield "
            ";
        }
        // line 45
        yield "            <div class=\"post-date\">
              ";
        // line 46
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["date"] ?? null), 46, $this->source), "html", null, true);
        yield "
              ";
        // line 47
        if ((($context["visibility_icon"] ?? null) && ($context["visibility_label"] ?? null))) {
            // line 48
            yield "                <svg class=\"margin-left-s icon-visibility\">
                  <title>";
            // line 49
            echo t("Visibility", array());
            yield "</title>
                  <use xlink:href=\"#icon-";
            // line 50
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["visibility_icon"] ?? null), 50, $this->source), "html", null, true);
            yield "\"></use>
                </svg>
                <strong>";
            // line 52
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["visibility_label"] ?? null), 52, $this->source), "html", null, true);
            yield "</strong>
              ";
        }
        // line 54
        yield "              ";
        if ( !($context["published"] ?? null)) {
            // line 55
            yield "                <span class=\"badge badge-default badge--pill\">
                  ";
            // line 56
            echo t("unpublished", array());
            // line 57
            yield "                </span>
              ";
        }
        // line 59
        yield "            </div>
          </div>
        </div>
      </div>
      ";
        // line 63
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "links", [], "any", false, false, true, 63)) {
            // line 64
            yield "          ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "links", [], "any", false, false, true, 64), 64, $this->source), "html", null, true);
            yield "
      ";
        }
        // line 66
        yield "    </div>
    <div class=\"margin-top-s iframe-container\">

        <div class=\"body-text\">
            ";
        // line 70
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->withoutFilter($this->sandbox->ensureToStringAllowed(($context["content"] ?? null), 70, $this->source), "links", "field_post_comments", "like_and_dislike", "field_post_image", "user_id"), "html", null, true);
        yield "
        </div>

      ";
        // line 73
        if ($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post_image", [], "any", false, false, true, 73))) {
            // line 74
            yield "        <p>";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post_image", [], "any", false, false, true, 74), 74, $this->source), "html", null, true);
            yield "</p>
      ";
        }
        // line 76
        yield "
      <div class=\"clearfix\"></div>
      ";
        // line 78
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "like_and_dislike", [], "any", false, false, true, 78), 78, $this->source), "html", null, true);
        yield "
    </div>

    ";
        // line 81
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post_comments", [], "any", false, false, true, 81)) {
            // line 82
            yield "        ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_post_comments", [], "any", false, false, true, 82), 82, $this->source), "html", null, true);
            yield "
    ";
        }
        // line 84
        yield "
  </div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["published", "attributes", "author_picture", "content", "date", "visibility_icon", "visibility_label"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/post/post.html.twig";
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
        return array (  182 => 84,  176 => 82,  174 => 81,  168 => 78,  164 => 76,  158 => 74,  156 => 73,  150 => 70,  144 => 66,  138 => 64,  136 => 63,  130 => 59,  126 => 57,  124 => 56,  121 => 55,  118 => 54,  113 => 52,  108 => 50,  104 => 49,  101 => 48,  99 => 47,  95 => 46,  92 => 45,  86 => 43,  84 => 42,  79 => 39,  73 => 37,  71 => 36,  66 => 34,  59 => 29,  57 => 26,  56 => 24,  51 => 21,  47 => 20,  43 => 19,  40 => 18,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
* @file post.html.twig
* Default theme implementation to present Post data.
*
* This template is used when viewing Post pages.
*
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
{{ attach_library('socialbase/post') }}
{{ attach_library('socialbase/page-node')}}

{%
  set classes = [
  'media',
  not published ? 'post-unpublished',
]
%}

<div class=\"card\">
  <div class=\"card__block\">

    <div class=\"media-wrapper\">
      <div {{ attributes.addClass(classes) }}>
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
            <div class=\"post-date\">
              {{ date }}
              {% if visibility_icon and visibility_label %}
                <svg class=\"margin-left-s icon-visibility\">
                  <title>{% trans %} Visibility {% endtrans %}</title>
                  <use xlink:href=\"#icon-{{ visibility_icon }}\"></use>
                </svg>
                <strong>{{ visibility_label }}</strong>
              {% endif %}
              {% if not published %}
                <span class=\"badge badge-default badge--pill\">
                  {% trans %} unpublished {% endtrans %}
                </span>
              {% endif %}
            </div>
          </div>
        </div>
      </div>
      {% if content.links %}
          {{ content.links }}
      {% endif %}
    </div>
    <div class=\"margin-top-s iframe-container\">

        <div class=\"body-text\">
            {{ content|without('links', 'field_post_comments', 'like_and_dislike', 'field_post_image', 'user_id') }}
        </div>

      {% if content.field_post_image|render %}
        <p>{{ content.field_post_image }}</p>
      {% endif %}

      <div class=\"clearfix\"></div>
      {{ content.like_and_dislike }}
    </div>

    {% if content.field_post_comments %}
        {{ content.field_post_comments }}
    {% endif %}

  </div>
</div>
", "themes/contrib/socialbase/templates/post/post.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/post/post.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 24, "if" => 36, "trans" => 49);
        static $filters = array("escape" => 19, "without" => 70, "render" => 73);
        static $functions = array("attach_library" => 19);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'trans'],
                ['escape', 'without', 'render'],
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
