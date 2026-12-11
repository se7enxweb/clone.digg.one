#?ini charset="utf-8"?
# eZ Publish configuration file for modules
#
# NOTE: It is not recommended to edit this files directly, instead
#       a file in override should be created for setting the
#       values that is required for your site. Either create
#       a file called settings/override/module.ini.append or
#       settings/override/module.ini.append.php for more security
#       in non-virtualhost modes (the .php file may already be present
#       and can be used for this purpose).

[System]
PrefixFilterClass=ezpRestDefaultRegexpPrefixFilter
ApiPrefix=/api

[ApiProvider]
#ProviderClass[]
ProviderClass[auth]=ezpRestAuthProvider
ProviderClass[ezpl]=ezp7xRestApiProvider
ProviderClass[ezp]=ezpRestApiProvider
# digg.one: members' own agents (sevenx_diggclone, doc/build-your-own-agent.md), /api/digg/v1/...
ProviderClass[digg]=sevenxDiggRestProvider

[DebugSettings]
Debug=enabled

[OutputSettings]
RendererClass[xhtml]=ezpContentXHTMLRenderer

[ezpRestContentController_viewContent_OutputSettings]
Template=rest_pagelayout.tpl

[CacheSettings]
# Global switch to enable/disable REST application cache
ApplicationCache=enabled

# Default value if no specific value has been defined for your controller/action
# If enabled, result of each service call will be cached
# You can refine this with setting specific to your controller/action
# The system will look for a [<controllerClass>_<action>_CacheSettings] block to check
# if cache can be used, and if so, which TTL to use
# If this block cannot be found, the system will search at the controller level,
# and so look for a [<controllerClass>_CacheSettings] block.
# See example block below for more information
# Basically this setting allow you to activate the cache to your controllers/actions individually
ApplicationCacheDefault=enabled

# Set default TTL to 10min, in seconds
DefaultCacheTTL=600

# Example for action "viewContent", in "ezpRestContentController" controller class
#[ezpRestContentController_viewContent_CacheSettings]
#ApplicationCache=enabled
#CacheTTL=3600

# Below an example for every actions contained in "ezpRestContentController" controller class
#[ezpRestContentController_CacheSettings]
#ApplicationCache=enabled
#CacheTTL=1200

# Switch to enable/disable Routes cache with APC
RouteApcCache=enabled
# TTL for Route APC cache, in seconds
RouteApcCacheTTL=3600

[Authentication]
# RequireAuthentication=disabled
RequireAuthentication=enabled
AuthenticationStyle=ezpRestOauthAuthenticationStyle
# AuthenticationStyle=ezpRestBasicAuthStyle
RequireHTTPS=enabled
# Default user to authenticate when authentication is disabled or the route used doesn't need authentication
# If left empty, site.ini/[UserSettings].AnonymousUserID will be used
DefaultUserID=

[OAuthSettings]
# OAuth token/authcode time to live, in seconds
# Default is one hour
# TokenTTL=3600
TokenTTL=3600

[RouteSettings]
RouteSettingImpl=ezpRestIniRouteFilter
# Pattern for the skip filter
# SkipFilter[]=controller_action;version
# If the version component is not listed version "1" is assumed.
SkipFilter[]
SkipFilter[]=ezpRestErrorController_show
SkipFilter[]=ezpRestAuthController_basicAuth
SkipFilter[]=ezpRestAuthController_oauthRequired
SkipFilter[]=ezpRestOauthTokenController_handleRequest
# Skip (auth) filter for every action in 'myController' which is of API version 2
#SkipFilter[]=myController_*;2

# For future use
# RunFilter[]

[PreRoutingFilters]
# Custom filters implementing ezpRestPreRoutingFilterInterface to be executed,
# before routes are created.
Filters[]

[RequestFilters]
# Custom filters implementing ezpRestRequestFilterInterface, to be executed,
# after the request object has been created.
Filters[]

[ResultFilters]
# Custom filters implementing ezpRestResultFilterInterface, to be executed,
# after the result has been computed.
Filters[]

[ResponseFilters]
# Custom filters implementing ezpRestResponseFilterInterface, to be executed,
# after the view has generated a response.
Filters[]

[ApiKeySettings]
# digg.one (2026-11-29): the routes of members' own agents (sevenxDiggRestProvider). GET routes need DefaultReadScope
# (read); submit needs publish (content/create, the web submit's policy); digg and undigg need vote, the web vote's
# policy contextual/read. Members' keys get read, publish and vote (Member role: apikey/create, Scope limitation).
Scopes[vote]=contextual/read
ScopeNames[vote]=Digg and undigg stories
RouteScopes[sevenxDiggRestController_submit]=publish
RouteScopes[sevenxDiggRestController_digg]=vote
RouteScopes[sevenxDiggRestController_undigg]=vote
# The old generic create route (ezprestapi's /api/ezpl/v2/content/node/create) creates through nxc_powercontent
# without the member's subtree and class limitations: a key needs a scope of its own for it, which members' keys
# are never given. Members post stories through /api/digg/v1/story/submit, which checks them.
Scopes[legacy_create]=content/create
ScopeNames[legacy_create]=Create content anywhere through the old generic create route (administrators only)
RouteScopes[ezp7xRestContentController_CreateContentNode]=legacy_create

[sevenxDiggRestController_CacheSettings]
# The answer cache keys an answer by route, user and URL parameters, not by the query string: /stories?category=&limit=
# would answer every query with the first one's result. digg's routes are read fresh (they are cheap).
ApplicationCache=disabled
