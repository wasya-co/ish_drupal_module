
-=--- 2026-12-22 replace_datadir()


  the method replace_datadir() in AdminController should do the following. look in the folder data/$sitename where $sitename is the name of the site: basename(\Drupal::getContainer()->getParameter("site.path"))

  when, for each *yml file in that folder (do not look in children folders, only this very folder) - for each yml file run replace_content_yml().

  Run the files sequentially, alphabetically.


