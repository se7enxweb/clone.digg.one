<?php /* #?ini charset="utf-8"?

# The administration, as digg.one's: the Exponential 6.0.15 admin defaults (admin4l design, no debug output, search
# statistics; Exponential UI (expui) is active through the kernel, site.ini [ExtensionSettings] RequiredExtensions[]),
# with the site's name, URL, mail addresses, dashboard start page, custom login page, hidden nodes shown, regional
# settings and view preferences.

[InformationCollectionSettings]
EmailReceiver=info@example.invalid

[SiteSettings]
SiteName=diggClone : Web Editor
SiteURL=edit.clone.digg.one
DefaultPage=content/dashboard
LoginPage=custom

[UserSettings]
RegistrationEmail=info@example.invalid

[SiteAccessSettings]
RequireUserLogin=true
RelatedSiteAccessList[]
RelatedSiteAccessList[]=edit
RelatedSiteAccessList[]=clone
ShowHiddenNodes=true

[DesignSettings]
SiteDesign=admin4l
AdditionalSiteDesignList[]
AdditionalSiteDesignList[]=admin4
AdditionalSiteDesignList[]=admin3
AdditionalSiteDesignList[]=admin2
AdditionalSiteDesignList[]=admin

[RegionalSettings]
Locale=eng-US
ContentObjectLocale=eng-US
ShowUntranslatedObjects=enabled
SiteLanguageList[]=eng-US
TextTranslation=enabled

[FileSettings]
VarDir=var/site

[ContentSettings]
CachedViewPreferences[full]=admin_navigation_content=1;admin_children_viewmode=list;admin_list_limit=1
TranslationList=

[MailSettings]
AdminEmail=info@example.invalid
EmailSender=info@example.invalid

[SearchSettings]
LogSearchStats=enabled

[DebugSettings]
DebugOutput=disabled
DebugRedirection=disabled

[TemplateSettings]
Debug=disabled
ShowXHTMLCode=disabled
ShowUsedTemplates=disabled
*/ ?>
