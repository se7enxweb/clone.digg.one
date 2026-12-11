<?php /* #?ini charset="utf-8"?
# Stylesheets and scripts get a new file name whenever a file changes, so browsers
# (mobile Chrome) never keep an old copy. DevelopmentMode=enabled would otherwise switch the packer off and link the
# original files. Packer=1 merges files without minifying; AppendLastModifiedTime puts the file time in the name.
[eZJSCore]
Packer=1

[Packer]
AppendLastModifiedTime=enabled
# as a fresh Exponential 6.0.15 install: the node server functions answer only users with the policy
[ezjscServer_ezjscnode]
RequirePolicy=enabled
*/ ?>
