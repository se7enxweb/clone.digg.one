<?php /* #?ini charset="utf-8"?

[MenuSettings]
AvailableMenuArray[]
AvailableMenuArray[]=TopOnly
AvailableMenuArray[]=LeftOnly
AvailableMenuArray[]=DoubleTop
AvailableMenuArray[]=LeftTop

[SelectedMenu]
CurrentMenu=LeftTop
TopMenu=flat_top
LeftMenu=flat_left

[TopOnly]
TitleText=Only top menu
MenuThumbnail=menu/top_only.jpg
TopMenu=flat_top
LeftMenu=

[LeftOnly]
TitleText=Left menu
MenuThumbnail=menu/left_only.jpg
TopMenu=
LeftMenu=flat_left

[DoubleTop]
TitleText=Double top menu
MenuThumbnail=menu/double_top.jpg
TopMenu=double_top
LeftMenu=

[LeftTop]
TitleText=Left and top
MenuThumbnail=menu/left_top.jpg
TopMenu=flat_top
LeftMenu=flat_left

[MenuContentSettings]
TopIdentifierList[]
TopIdentifierList[]=folder
TopIdentifierList[]=category
TopIdentifierList[]=link
TopIdentifierList[]=article
TopIdentifierList[]=feedback_form
LeftIdentifierList[]
LeftIdentifierList[]=folder
LeftIdentifierList[]=feedback_form

# digg.one header menu (design digg, templates/menu/dropdown.tpl; owner request 2026-12-10)
[TopMenuSettings]
# Top-level entries left out of the header menu; their pages keep working and the footer still links them
# (94: contact; 687: c, the categories, whose mega menu opens from "stories" instead)
HiddenNodeIDs[]
HiddenNodeIDs[]=94
HiddenNodeIDs[]=687
# The header item that opens the categories mega menu (sevenx_diggclone 1.1.27): stories (707), as on digg.one
MegaMenuNodeID=707
# Top-level entries moved to the end of the header menu, in this order, without changing the content's order
# (71: about)
LastNodeIDs[]
LastNodeIDs[]=71
*/ ?>