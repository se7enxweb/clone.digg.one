#?ini charset="utf-8"?
# eZ Publish configuration file.
#
# NOTE: It is not recommended to edit this files directly, instead
#       a file in override should be created for setting the
#       values that is required for your site. Either create
#       a file called settings/override/collect.ini.append or
#       settings/override/collect.ini.append.php for more security
#       in non-virtualhost modes (the .php file may already be present
#       and can be used for this purpose).

[InfoSettings]
# The default information collection type
Type=form
# Matches class id or identifier to information collection type
TypeList[]
TypeList[story]=story
TypeList[youtube_video]=youtube_video
TypeList[instagram_video]=instagram_video
TypeList[image]=image
TypeList[poll]=poll
TypeList[feedback_form]=feedback_form
TypeList[bug_report_form]=bug_report_form
TypeList[feedback]=feedback
# Which attribute to look for in the object to determine type
# if found the content of the attribute will be used for type
TypeAttribute=collection_type

[EmailSettings]
SendEmail=enabled
# Matches class id or identifier to information collection type
SendEmailList[poll]=disabled
SendEmailList[story]=disabled
SendEmailList[feedback_form]=enabled
SendEmailList[bug_report_form]=enabled
SendEmailList[youtube_video]=disabled
SendEmailList[instagram_video]=disabled
SendEmailList[image]=disabled
# Which attribute to look for in the object to determine
# if an email should be sent.
# If found the setting will override all other settings.
SendEmailAttribute=collection_email

[DisplaySettings]
# result   - Display IC result, for instance poll result or your form data
# redirect - Redirect to a specific url
# node     - Redirect back to content node
Display=node
# Matches class id or identifier to information collection type
DisplayList[]
#DisplayList[poll]=result
DisplayList[feedback_form]=result
DisplayList[bug_report_form]=result
DisplayList[story]=redirect
DisplayList[youtube_video]=redirect
DisplayList[instagram_video]=redirect
DisplayList[image]=redirect
DisplayAttribute=collection_display
# The url to redirect to if DisplayHandling is set to redirect
RedirectURL=/
# Matches class id or identifier to information collection type
RedirectURLList[]
RedirectURLList[image]=/c/images
RedirectURLAttribute=collection_redirect

[CollectionSettings]
# if enabled then information from anonymous users can be collected
CollectAnonymousData=enabled
# Same as CollectAnonymousData but is a list with of IC types and
# their override settings, if specified it will override default setting
CollectAnonymousDataList[]
CollectAnonymousDataList[poll]=enabled
CollectAnonymousDataList[feedback_form]=enabled
CollectAnonymousDataList[bug_report_form]=enabled
CollectAnonymousDataList[story]=enabled
CollectAnonymousDataList[youtube_video]=enabled
CollectAnonymousDataList[instagram_video]=enabled
CollectAnonymousDataList[image]=enabled
CollectAnonymousDataAttribute=collection_anonymous
# Are collected data sensitive? If true then user will be able to view collected
# data only when previously submit a form
CollectSensitiveData=true
# Same as CollectSensitiveData but is a list with of IC types and
# their override settings, if specified it will override default setting
CollectSensitiveDataList[]
CollectSensitiveDataList[poll]=false
CollectSensitiveDataList[feedback_form]=false
CollectSensitiveDataList[bug_report_form]=false
CollectSensitiveDataList[story]=false
CollectSensitiveDataList[youtube_video]=false
CollectSensitiveDataList[instagram_video]=false
CollectSensitiveDataList[image]=false
# How information collection is handled in terms of user identification
#
# multiple  - each user can submit multiple data
# unique    - one set of data per user, if already exists give a warning
# overwrite - one set of data per user but new entry overwrites old one
CollectionUserData=overwrite
# Matches class id or identifier to information collection type
CollectionUserDataList[]
#CollectionUserDataList[feedback]=multiple
CollectionUserDataList[poll]=unique
CollectionUserDataList[feedback_form]=unique
CollectionUserDataList[bug_report_form]=unique
CollectionUserDataList[story]=overwrite
CollectionUserDataList[youtube_video]=overwrite
CollectionUserDataList[instagram_video]=overwrite
CollectionUserDataList[image]=overwrite
CollectionUserDataAttribute=collection_userdata
