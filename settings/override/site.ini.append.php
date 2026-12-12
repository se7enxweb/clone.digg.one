<?php /* #?ini charset="utf-8"?

[DebugSettings]
DebugOutput=disabled
DebugByUser=disabled
DebugByIP=disabled

[Session]
# The kernel's own session cookie name (eZSESSID, plus a digest of the siteaccess where SessionNamePerSiteAccess is
# enabled) instead of PHP's PHPSESSID: the site.ini default SessionNameHandler=default keeps php.ini's session.name.
# The page cache rules and the other Exponential sites expect eZSESSID*.
SessionNameHandler=custom

[TemplateSettings]
ShowUsedTemplates=disabled
TemplateCache=enabled

[ExtensionSettings]
ActiveExtensions[]
ActiveExtensions[]=bcrssfeeds
ActiveExtensions[]=createmultiplelocationruleevent
ActiveExtensions[]=ezssp
ActiveExtensions[]=autorss
ActiveExtensions[]=powercontent
ActiveExtensions[]=ezownerchange
ActiveExtensions[]=sevenx_digg
ActiveExtensions[]=sevenx_diggclone
ActiveExtensions[]=ezpm
ActiveExtensions[]=jvembedtag
ActiveExtensions[]=ezjscore
ActiveExtensions[]=ezoe
ActiveExtensions[]=recaptcha
# ezformtoken: every POST of a signed-in member carries and is checked against a session token
ActiveExtensions[]=ezformtoken
##ActiveExtensions[]=ezwt
ActiveExtensions[]=ezstarrating
ActiveExtensions[]=ezgmaplocation
ActiveExtensions[]=ezautosave
ActiveExtensions[]=ezodf
##ActiveExtensions[]=ezie
#ActiveExtensions[]=owsimpleoperator
ActiveExtensions[]=ezprestapi
##ActiveExtensions[]=ezprestapiprovider
ActiveExtensions[]=bcurlaliaswithdash
ActiveExtensions[]=sevenx_themes_simple
ActiveExtensions[]=ezpaypal
ActiveExtensions[]=owsimpleoperator
ActiveExtensions[]=swark
ActiveExtensions[]=bcgooglesitemaps
ActiveExtensions[]=bcwebsitestatistics
ActiveExtensions[]=bccie
ActiveExtensions[]=enhancedselection2
ActiveExtensions[]=enhancedezbinaryfile
ActiveExtensions[]=xrowextract
ActiveExtensions[]=xrowmetadata
ActiveExtensions[]=bcwebshop
ActiveExtensions[]=ezwebin
ActiveExtensions[]=ezmultiupload
ActiveExtensions[]=ezie
ActiveExtensions[]=ezodf
ActiveExtensions[]=ezprestapiprovider
ActiveExtensions[]=ezmultiupload
ActiveExtensions[]=ezautosave
# remove in from production
ActiveExtensions[]=ezchangeclass
ActiveExtensions[]=exp_request_shield

[FileSettings]

[URLTranslator]
TransformationGroup=urlalias_compat
CompatWordSeparator=dash

[UserSettings]
LogoutRedirect=/
#VerifyUserType=email
VerifyUserType=

[SiteSettings]
DefaultAccess=clone
SiteList[]
SiteList[]=clone
SiteList[]=edit
#RootNodeDepth=1

[SiteAccessSettings]
ForceVirtualHost=true
CheckValidity=false
AvailableSiteAccessList[]
AvailableSiteAccessList[]=clone
AvailableSiteAccessList[]=edit
MatchOrder=host
HostMatchMapItems[]
HostMatchMapItems[]=clone.digg.one;clone
HostMatchMapItems[]=edit.clone.digg.one;edit

[DesignSettings]
DesignLocationCache=enabled

[RegionalSettings]
TranslationSA[]

[FileSettings]
VarDir=var/site

[MailSettings]
Transport=sendmail
AdminEmail=info@example.invalid
EmailSender=info@example.invalid

[ContentSettings]
# EditDirtyObjectAction=showversions
EditDirtyObjectAction=usecurrent

[RSSSettings]
# RSS import handler Extension settings
# Must be placed in <extension directory>/<active extension>/rss/ezrssimporthandler.php
# ActiveExtensions[]

# List of numbers of objects being included in the RSS feed.
# This list is being shown in the RSS export edit admin interface.
NumberOfObjectsList[]
NumberOfObjectsList[]=5
NumberOfObjectsList[]=10
NumberOfObjectsList[]=20
NumberOfObjectsList[]=30
NumberOfObjectsList[]=40
NumberOfObjectsList[]=50
NumberOfObjectsList[]=100
NumberOfObjectsList[]=150
NumberOfObjectsList[]=250
NumberOfObjectsList[]=350

# Selected by default in the RSS export edit GUI.
NumberOfObjectsDefault=20

# Cache Time in Seconds
#
# The timespan a RSS feed is served from the cache in seconds.
# After the end of the timespan, the RSS feed is regenerated and
# again served from the cache.
#
# This means that changes to the content being fed show up
# after the maximum cache time at the latest.
#
# "CacheTime = 0" turns off cacheing.
CacheTime=1200

# The list of available RSS versions.
AvailableVersionList[]
AvailableVersionList[]=1.0
AvailableVersionList[]=2.0
AvailableVersionList[]=ATOM
# Selected by default in the RSS export edit GUI.
# DefaultVersion=2.0
DefaultVersion=ATOM

[EmbedViewModeSettings]
AvailableViewModes[]
AvailableViewModes[]=embed
AvailableViewModes[]=embed-inline
InlineViewModes[]
InlineViewModes[]=embed-inline



# The form-token secret: set your own long random value before going live (see README.md)
[HTMLForms]
#Secret=
*/ ?>
