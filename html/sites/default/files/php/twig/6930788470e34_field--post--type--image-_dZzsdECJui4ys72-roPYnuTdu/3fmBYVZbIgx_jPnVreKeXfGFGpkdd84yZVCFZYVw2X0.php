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

/* profiles/contrib/social/modules/social_features/social_post/modules/social_post_album/templates/field--post--type--image--album.html.twig */
class __TwigTemplate_77f35bf5e8f7e3e4dfc2ba1ff00d27c6 extends Template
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
        // line 1
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("social_post_album/social-post-album--post"), "html", null, true);
        yield "

";
        // line 4
        if ((($context["total_post_image_count"] ?? null) == 1)) {
            // line 6
            $context["classes"] = ["single-image"];
        }
        // line 11
        yield "
";
        // line 13
        yield "<div";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null), "social-post-album--post-gallery"], "method", false, false, true, 13), 13, $this->source), "html", null, true);
        yield ">
  ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["index"] => $context["item"]) {
            // line 15
            yield "    <div class=\"post-with-image\">
      <a";
            // line 16
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 16), 16, $this->source), "html", null, true);
            yield "\">
        ";
            // line 17
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "content", [], "any", false, false, true, 17), 17, $this->source), "html", null, true);
            yield "

        ";
            // line 19
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, true, 19) && (($context["more_posts_count"] ?? null) > 0))) {
                // line 20
                yield "          <span class=\"plus-count\">
            <span class=\"plus-count--wrapper\">
              <span class=\"text-plus\">+</span>
              ";
                // line 23
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["more_posts_count"] ?? null), 23, $this->source), "html", null, true);
                yield "
            </span>
          </span>
        ";
            }
            // line 27
            yield "      </a>
    </div>
  ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['length'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['index'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["total_post_image_count", "attributes", "items", "loop", "more_posts_count"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "profiles/contrib/social/modules/social_features/social_post/modules/social_post_album/templates/field--post--type--image--album.html.twig";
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
        return array (  117 => 30,  101 => 27,  94 => 23,  89 => 20,  87 => 19,  82 => 17,  78 => 16,  75 => 15,  58 => 14,  53 => 13,  50 => 11,  47 => 6,  45 => 4,  40 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{{ attach_library('social_post_album/social-post-album--post') }}

{# Add class if we have only 1 image #}
{% if total_post_image_count == 1 %}
{%
  set classes = [
    'single-image',
  ]
%}
{% endif %}

{# @see field--field-post-image.html.twig #}
<div{{ attributes.addClass(classes, 'social-post-album--post-gallery') }}>
  {% for index, item in items %}
    <div class=\"post-with-image\">
      <a{{ item.attributes }}\">
        {{ item.content }}

        {% if loop.last and more_posts_count > 0 %}
          <span class=\"plus-count\">
            <span class=\"plus-count--wrapper\">
              <span class=\"text-plus\">+</span>
              {{ more_posts_count }}
            </span>
          </span>
        {% endif %}
      </a>
    </div>
  {% endfor %}
</div>
", "profiles/contrib/social/modules/social_features/social_post/modules/social_post_album/templates/field--post--type--image--album.html.twig", "/var/www/html/html/profiles/contrib/social/modules/social_features/social_post/modules/social_post_album/templates/field--post--type--image--album.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("if" => 4, "set" => 6, "for" => 14);
        static $filters = array("escape" => 1);
        static $functions = array("attach_library" => 1);

        try {
            $this->sandbox->checkSecurity(
                ['if', 'set', 'for'],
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
