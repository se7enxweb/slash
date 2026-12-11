<?php /* #?ini charset="utf-8"?

# diggClone: the public site. Its design and settings are those of digg.one's public siteaccess (design "digg"
# of the sevenx_diggclone extension); the brand and the addresses are this site's own: change them here and in
# settings/override/diggbrand.ini.append.php (see README.md, "Rebranding").

[TemplateSettings]
ShowUsedTemplates=disabled
TemplateCache=enabled

[DebugSettings]
DebugOutput=disabled

[InformationCollectionSettings]
EmailReceiver=info@example.invalid

[Session]
SessionNamePerSiteAccess=disabled

[SiteSettings]
SiteName=slash
SiteURL=demo.slashnews.earth
LoginPage=embedded
AdditionalLoginFormActionURL=https://edit.demo.slashnews.earth/user/login
SiteDescription=slash is a social news site: members submit stories, vote them up and discuss them.
RootNodeDepth=2
IndexPage=/content/view/full/707
DefaultPage=/content/view/full/707
MetaDataArray[author]=slash
MetaDataArray[copyright]=slash
MetaDataArray[description]=slash is a social news site: members submit stories, vote them up and discuss them.
MetaDataArray[keywords]=slash, social news, community, stories, voting, news

[UserSettings]
RegistrationEmail=info@example.invalid

[SiteAccessSettings]
CheckValidity=false
RequireUserLogin=false
RelatedSiteAccessList[]
RelatedSiteAccessList[]=slashnews
RelatedSiteAccessList[]=edit
ShowHiddenNodes=false
PathPrefix=slash
PathPrefixExclude[]
PathPrefixExclude[]=media
PathPrefixExclude[]=users

[ContentSettings]
TranslationList=
StaticCache=disabled

[DesignSettings]
SiteDesign=slashnews
AdditionalSiteDesignList[]
AdditionalSiteDesignList[]=digg
AdditionalSiteDesignList[]=digg_account
AdditionalSiteDesignList[]=ezwebin
AdditionalSiteDesignList[]=standard
AdditionalSiteDesignList[]=base

[RegionalSettings]
Locale=eng-US
ContentObjectLocale=eng-US
ShowUntranslatedObjects=disabled
SiteLanguageList[]
SiteLanguageList[]=eng-US
TextTranslation=enabled

[FileSettings]
VarDir=var/site

[MailSettings]
AdminEmail=info@example.invalid
EmailSender=info@example.invalid
*/ ?>
