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

/* themes/contrib/socialbase/templates/profile/profile--profile--small_teaser.html.twig */
class __TwigTemplate_1f54b207a5d26b96780a6126135f0d1b extends Template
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
        // line 24
        yield "
<div class=\"card__block card__block--list teaser--small\">
  <div class=\"card__text list-item\">
    <a href=\"";
        // line 27
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["profile_home"] ?? null), 27, $this->source), "html", null, true);
        yield "\" ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["avatar_attributes"] ?? null), 27, $this->source), "html", null, true);
        yield " title=\"";
        echo t("profile avatar", array());
        yield "\">
      <span class=\"list-item__avatar list-item__avatar--medium\">
        ";
        // line 29
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_image", [], "any", false, false, true, 29), 29, $this->source), "html", null, true);
        yield "
      </span>
    </a>


    <a href=\"";
        // line 34
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["profile_home"] ?? null), 34, $this->source), "html", null, true);
        yield "\" ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["link_attributes"] ?? null), 34, $this->source), "html", null, true);
        yield " title=\"";
        echo t("profile information", array());
        yield "\">
      <span class=\"list-item__text\">
        <span class=\"teaser--small__title\">
          ";
        // line 37
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["profile_name"] ?? null), 37, $this->source), "html", null, true);
        yield "
          ";
        // line 38
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["profile_name_extra"] ?? null), 38, $this->source), "html", null, true);
        yield "
        </span>
        ";
        // line 40
        if (($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_function", [], "any", false, false, true, 40)) || $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_organization", [], "any", false, false, true, 40)))) {
            // line 41
            yield "          <div class=\"list-item__text--small\">
            ";
            // line 42
            if ($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_organization", [], "any", false, false, true, 42))) {
                // line 43
                yield "              ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("@function @ @organization", ["@function" => $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_function", [], "any", false, false, true, 43), 43, $this->source)), "@organization" => $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_organization", [], "any", false, false, true, 43), 43, $this->source))]));
                yield "
            ";
            } else {
                // line 45
                yield "              ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_profile_function", [], "any", false, false, true, 45), 45, $this->source), "html", null, true);
                yield "
            ";
            }
            // line 47
            yield "          </div>
        ";
        }
        // line 49
        yield "      </span>
    </a>
  </div>

</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["profile_home", "avatar_attributes", "content", "link_attributes", "profile_name", "profile_name_extra"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/profile/profile--profile--small_teaser.html.twig";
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
        return array (  104 => 49,  100 => 47,  94 => 45,  88 => 43,  86 => 42,  83 => 41,  81 => 40,  76 => 38,  72 => 37,  62 => 34,  54 => 29,  45 => 27,  40 => 24,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 *
 * Default theme implementation for profiles.
 *
 * Available variables:
 * - content: Items for the content of the profile.
 *   Use 'content' to print them all, or print a subset such as
 *   'content.title'. Use the following code to exclude the
 *   printing of a given child element:
 *   @code
 *   {{ content|without('title') }}
 *   @endcode
 * - attributes: HTML attributes for the wrapper.
 * - profile: The profile object.
 * - url: The profile URL.
 * - avatar_attributes: HTML attributes for the link with an avatar.
 * - link_attributes: HTML attributes for the link with a username.
 *
 * @ingroup themeable
 */
#}

<div class=\"card__block card__block--list teaser--small\">
  <div class=\"card__text list-item\">
    <a href=\"{{ profile_home }}\" {{ avatar_attributes }} title=\"{% trans %} profile avatar {% endtrans %}\">
      <span class=\"list-item__avatar list-item__avatar--medium\">
        {{ content.field_profile_image }}
      </span>
    </a>


    <a href=\"{{ profile_home }}\" {{ link_attributes }} title=\"{% trans %} profile information {% endtrans %}\">
      <span class=\"list-item__text\">
        <span class=\"teaser--small__title\">
          {{ profile_name }}
          {{ profile_name_extra }}
        </span>
        {% if content.field_profile_function|render or content.field_profile_organization|render %}
          <div class=\"list-item__text--small\">
            {% if content.field_profile_organization|render %}
              {{ '@function @ @organization'|t({'@function': content.field_profile_function|render, '@organization': content.field_profile_organization|render}) }}
            {% else %}
              {{ content.field_profile_function }}
            {% endif %}
          </div>
        {% endif %}
      </span>
    </a>
  </div>

</div>
", "themes/contrib/socialbase/templates/profile/profile--profile--small_teaser.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/profile/profile--profile--small_teaser.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("trans" => 27, "if" => 40);
        static $filters = array("escape" => 27, "render" => 40, "t" => 43);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['trans', 'if'],
                ['escape', 'render', 't'],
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
